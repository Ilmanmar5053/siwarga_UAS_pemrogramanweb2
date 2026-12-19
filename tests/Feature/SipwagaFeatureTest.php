<?php

namespace Tests\Feature;

use App\Models\AnggotaKeluarga;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SipwagaFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_registration_validates_nik_and_no_kk_length(): void
    {
        $response = $this->post('/register', [
            'name' => 'Warga Test',
            'nik' => '12345',
            'no_kk' => '12345',
            'blok_rumah' => 'Blok A1 No. 02',
            'no_hp' => '08123456789',
            'email' => 'wargatest@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['nik', 'no_kk']);
        $this->assertGuest();
    }

    public function test_warga_can_crud_anggota_keluarga_and_cannot_access_others(): void
    {
        $warga1 = User::factory()->create(['role' => User::ROLE_WARGA]);
        $warga2 = User::factory()->create(['role' => User::ROLE_WARGA]);

        // Create
        $this->actingAs($warga1)
            ->post(route('anggota-keluarga.store'), [
                'nik' => '3673045204880011',
                'nama_lengkap' => 'Siti Aminah',
                'hubungan_keluarga' => 'Istri',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1990-05-10',
                'pekerjaan' => 'Ibu Rumah Tangga',
            ])
            ->assertRedirect(route('anggota-keluarga.index'));

        $anggota = AnggotaKeluarga::first();
        $this->assertNotNull($anggota);
        $this->assertEquals($warga1->id, $anggota->user_id);

        // Warga 2 cannot edit or delete Warga 1's family member
        $this->actingAs($warga2)
            ->get(route('anggota-keluarga.edit', $anggota))
            ->assertForbidden();

        $this->actingAs($warga2)
            ->delete(route('anggota-keluarga.destroy', $anggota))
            ->assertForbidden();

        // Update
        $this->actingAs($warga1)
            ->put(route('anggota-keluarga.update', $anggota), [
                'nik' => '3673045204880011',
                'nama_lengkap' => 'Siti Aminah Updated',
                'hubungan_keluarga' => 'Istri',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1990-05-10',
                'pekerjaan' => 'Wiraswasta',
            ])
            ->assertRedirect(route('anggota-keluarga.index'));

        $this->assertDatabaseHas('anggota_keluarga', [
            'id' => $anggota->id,
            'nama_lengkap' => 'Siti Aminah Updated',
        ]);

        // Delete
        $this->actingAs($warga1)
            ->delete(route('anggota-keluarga.destroy', $anggota))
            ->assertRedirect(route('anggota-keluarga.index'));

        $this->assertDatabaseMissing('anggota_keluarga', ['id' => $anggota->id]);
    }

    public function test_pengaduan_creation_and_admin_timeline_update(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $warga = User::factory()->create(['role' => User::ROLE_WARGA]);

        // Warga creates pengaduan
        $this->actingAs($warga)
            ->post(route('pengaduan.store'), [
                'judul' => 'Lampu Jalan Mati',
                'kategori' => 'Penerangan Jalan',
                'lokasi_kejadian' => 'Blok A2 No. 12',
                'isi_laporan' => 'Lampu jalan mati total sejak semalam.',
            ])
            ->assertRedirect();

        $pengaduan = Pengaduan::first();
        $this->assertNotNull($pengaduan);
        $this->assertEquals(Pengaduan::STATUS_DIAJUKAN, $pengaduan->status);
        $this->assertCount(1, $pengaduan->timelines);

        // Warga cannot update status
        $this->actingAs($warga)
            ->patch(route('pengaduan.update-status', $pengaduan), [
                'status' => Pengaduan::STATUS_SELESAI,
                'catatan' => 'Coba ubah sendiri',
            ])
            ->assertForbidden();

        // Admin updates status -> timeline grows
        $this->actingAs($admin)
            ->patch(route('pengaduan.update-status', $pengaduan), [
                'status' => Pengaduan::STATUS_DIPROSES,
                'catatan' => 'Sedang dicek oleh pengurus RT 009.',
            ])
            ->assertRedirect(route('pengaduan.show', $pengaduan));

        $pengaduan->refresh();
        $this->assertEquals(Pengaduan::STATUS_DIPROSES, $pengaduan->status);
        $this->assertCount(2, $pengaduan->timelines);

        // Owner warga can still edit their own pengaduan, while other warga cannot
        $this->actingAs($warga)
            ->get(route('pengaduan.edit', $pengaduan))
            ->assertOk();

        $otherWarga = User::factory()->create(['role' => User::ROLE_WARGA]);
        $this->actingAs($otherWarga)
            ->get(route('pengaduan.edit', $pengaduan))
            ->assertForbidden();

        $this->actingAs($otherWarga)
            ->delete(route('pengaduan.destroy', $pengaduan))
            ->assertForbidden();

        // Admin can delete any pengaduan
        $this->actingAs($admin)
            ->delete(route('pengaduan.destroy', $pengaduan))
            ->assertRedirect(route('pengaduan.index'));

        $this->assertDatabaseMissing('pengaduan', ['id' => $pengaduan->id]);
    }

    public function test_admin_can_edit_update_and_delete_warga(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $warga = User::factory()->create([
            'role' => User::ROLE_WARGA,
            'name' => 'Joko Susilo',
            'nik' => '3673041508850091',
            'no_kk' => '3673041508120091',
            'blok_rumah' => 'Blok C1 No. 01',
            'no_hp' => '081234567890',
        ]);

        // Warga cannot access admin edit/update/delete routes
        $this->actingAs($warga)->get(route('warga.edit', $warga))->assertForbidden();
        $this->actingAs($warga)->delete(route('warga.destroy', $warga))->assertForbidden();

        // Admin can view edit page and update warga
        $this->actingAs($admin)
            ->get(route('warga.edit', $warga))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('warga.update', $warga), [
                'name' => 'Joko Susilo Updated',
                'nik' => $warga->nik,
                'no_kk' => $warga->no_kk,
                'blok_rumah' => 'Blok C1 No. 02',
                'no_hp' => '081299998888',
                'email' => $warga->email,
            ])
            ->assertRedirect(route('warga.index'));

        $this->assertDatabaseHas('users', [
            'id' => $warga->id,
            'name' => 'Joko Susilo Updated',
            'blok_rumah' => 'Blok C1 No. 02',
            'no_hp' => '081299998888',
        ]);

        // Admin can delete warga
        $this->actingAs($admin)
            ->delete(route('warga.destroy', $warga))
            ->assertRedirect(route('warga.index'));

        $this->assertDatabaseMissing('users', ['id' => $warga->id]);
    }

    public function test_admin_and_warga_can_export_pdf_reports(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $warga = User::factory()->create(['role' => User::ROLE_WARGA]);

        Pengaduan::create([
            'user_id' => $warga->id,
            'kode_tiket' => 'ADU-202612-099',
            'judul' => 'Jalan Berlubang Blok B3',
            'kategori' => 'Infrastruktur & Jalan',
            'lokasi_kejadian' => 'Depan Blok B3 No. 2',
            'isi_laporan' => 'Mohon perbaikan jalan berlubang.',
            'status' => Pengaduan::STATUS_DIAJUKAN,
        ]);

        // Both roles can export pengaduan PDF
        $this->actingAs($admin)
            ->get(route('pengaduan.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($warga)
            ->get(route('pengaduan.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Admin can export warga PDF, warga cannot
        $this->actingAs($admin)
            ->get(route('warga.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($warga)
            ->get(route('warga.export-pdf'))
            ->assertForbidden();

        // Warga can export anggota keluarga PDF
        $this->actingAs($warga)
            ->get(route('anggota-keluarga.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_create_warga_with_anggota_keluarga(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $warga = User::factory()->create(['role' => User::ROLE_WARGA]);

        // Warga cannot access admin create/store routes
        $this->actingAs($warga)->get(route('warga.create'))->assertForbidden();
        $this->actingAs($warga)->post(route('warga.store'), [])->assertForbidden();

        $this->actingAs($admin)
            ->get(route('warga.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('warga.store'), [
                'name' => 'Rahmat Hidayat',
                'nik' => '3673041508850101',
                'no_kk' => '3673041508120101',
                'blok_rumah' => 'Blok D1 No. 08',
                'no_hp' => '081234560101',
                'email' => 'rahmat@warga.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'anggota' => [
                    [
                        'nik' => '3673041508850102',
                        'nama_lengkap' => 'Siti Aminah',
                        'hubungan_keluarga' => 'Istri',
                        'jenis_kelamin' => 'P',
                        'tanggal_lahir' => '1990-04-12',
                        'pekerjaan' => 'Ibu Rumah Tangga',
                    ],
                    [
                        'nik' => '3673041508850103',
                        'nama_lengkap' => 'Rizky Hidayat',
                        'hubungan_keluarga' => 'Anak',
                        'jenis_kelamin' => 'L',
                        'tanggal_lahir' => '2016-08-20',
                        'pekerjaan' => 'Pelajar',
                    ],
                ],
            ])
            ->assertRedirect(route('warga.index'));

        $created = User::where('email', 'rahmat@warga.test')->first();
        $this->assertNotNull($created);
        $this->assertEquals(User::ROLE_WARGA, $created->role);
        $this->assertCount(2, $created->anggotaKeluarga);
    }
}
