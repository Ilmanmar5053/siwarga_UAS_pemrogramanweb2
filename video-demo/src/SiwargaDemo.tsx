import React from 'react';
import {
  AbsoluteFill,
  Audio,
  Img,
  Sequence,
  interpolate,
  spring,
  staticFile,
  useCurrentFrame,
  useVideoConfig,
} from 'remotion';
import { CAPTIONS, FPS, SCENES, SceneSlide, TOTAL_FRAMES } from './timelineData';

const IntroSlide: React.FC<{ scene: SceneSlide }> = ({ scene }) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();

  const fadeIn = interpolate(frame, [0, 25], [0, 1], { extrapolateRight: 'clamp' });
  const cardSlide = spring({ frame: Math.max(0, frame - 12), fps, config: { damping: 18 } });
  const rolesFade = interpolate(frame, [60, 95], [0, 1], { extrapolateRight: 'clamp' });

  return (
    <AbsoluteFill
      style={{
        backgroundColor: '#F8FAFC',
        fontFamily: 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
        padding: '70px 100px',
        justifyContent: 'center',
        opacity: fadeIn,
      }}
    >
      <div style={{ maxWidth: 1600, margin: '0 auto', width: '100%' }}>
        <div
          style={{
            display: 'inline-block',
            padding: '8px 20px',
            backgroundColor: '#EFF6FF',
            color: '#1D4ED8',
            border: '1px solid #BFDBFE',
            borderRadius: 999,
            fontSize: 20,
            fontWeight: 700,
            letterSpacing: 1,
            marginBottom: 24,
          }}
        >
          {scene.badge}
        </div>

        <h1
          style={{
            fontSize: 56,
            fontWeight: 800,
            color: '#0F172A',
            lineHeight: 1.15,
            margin: '0 0 16px 0',
          }}
        >
          {scene.title}
        </h1>

        <p
          style={{
            fontSize: 26,
            color: '#475569',
            margin: '0 0 40px 0',
            lineHeight: 1.4,
          }}
        >
          Perum Puri Delta Kiara, RT 009 / RW 006, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten
        </p>

        <div
          style={{
            display: 'grid',
            gridTemplateColumns: '1.1fr 0.9fr',
            gap: 28,
            transform: `translateY(${(1 - cardSlide) * 24}px)`,
            opacity: cardSlide,
          }}
        >
          {/* Identitas Mahasiswa */}
          <div
            style={{
              backgroundColor: '#FFFFFF',
              border: '1px solid #E2E8F0',
              borderRadius: 16,
              padding: '32px 36px',
              boxShadow: '0 4px 16px rgba(15, 23, 42, 0.05)',
            }}
          >
            <div style={{ fontSize: 18, fontWeight: 700, color: '#2563EB', marginBottom: 18, letterSpacing: 0.5 }}>
              IDENTITAS MAHASISWA
            </div>
            <div style={{ display: 'grid', gridTemplateColumns: '200px 1fr', rowGap: 14, fontSize: 24, color: '#1E293B' }}>
              <span style={{ color: '#64748B', fontWeight: 500 }}>Nama</span>
              <span style={{ fontWeight: 700 }}>: ILMAN</span>

              <span style={{ color: '#64748B', fontWeight: 500 }}>NIM</span>
              <span style={{ fontWeight: 700 }}>: 231091750030</span>

              <span style={{ color: '#64748B', fontWeight: 500 }}>Kelas</span>
              <span style={{ fontWeight: 700 }}>: 06SISE001</span>

              <span style={{ color: '#64748B', fontWeight: 500 }}>Dosen Pengampu</span>
              <span style={{ fontWeight: 700 }}>: Bapak Leo Sandy, S.Kom., M.Kom.</span>
            </div>
          </div>

          {/* Arsitektur Multi-User */}
          <div
            style={{
              backgroundColor: '#FFFFFF',
              border: '1px solid #E2E8F0',
              borderRadius: 16,
              padding: '32px 36px',
              boxShadow: '0 4px 16px rgba(15, 23, 42, 0.05)',
              opacity: rolesFade,
            }}
          >
            <div style={{ fontSize: 18, fontWeight: 700, color: '#2563EB', marginBottom: 18, letterSpacing: 0.5 }}>
              ARSITEKTUR MULTI-USER &amp; TECH STACK
            </div>
            <div style={{ display: 'flex', flexDirection: 'column', gap: 14 }}>
              <div style={{ padding: '14px 18px', backgroundColor: '#EFF6FF', borderRadius: 10, border: '1px solid #BFDBFE' }}>
                <div style={{ fontSize: 20, fontWeight: 700, color: '#1E40AF' }}>1. Role Admin (Pengurus RT 009)</div>
                <div style={{ fontSize: 17, color: '#3B82F6', marginTop: 4 }}>
                  Pantau semua laporan, update status &amp; timeline, kelola data Warga/KK
                </div>
              </div>
              <div style={{ padding: '14px 18px', backgroundColor: '#F0FDF4', borderRadius: 10, border: '1px solid #BBF7D0' }}>
                <div style={{ fontSize: 20, fontWeight: 700, color: '#166534' }}>2. Role Warga (Kepala Keluarga)</div>
                <div style={{ fontSize: 17, color: '#15803D', marginTop: 4 }}>
                  Registrasi mandiri, CRUD anggota keluarga, kirim pengaduan &amp; pantau timeline
                </div>
              </div>
              <div style={{ fontSize: 18, color: '#475569', fontWeight: 600, marginTop: 4 }}>
                Stack: Laravel 13 • Laravel Breeze • Tailwind CSS • MySQL
              </div>
            </div>
          </div>
        </div>
      </div>
    </AbsoluteFill>
  );
};

const OutroSlide: React.FC<{ scene: SceneSlide }> = ({ scene }) => {
  const frame = useCurrentFrame();
  const fadeIn = interpolate(frame, [0, 25], [0, 1], { extrapolateRight: 'clamp' });

  const points = [
    'Multi-User Authentication & Role Middleware (Admin Pengurus RT & Warga)',
    'CRUD Data Anggota Keluarga dengan Proteksi Kepemilikan (403)',
    'Transaksi Pengaduan & Dashboard Timeline Progres yang Mudah Dibaca',
    'Validasi Input Server-Side Ketat (NIK & No. KK 16 Digit, Upload Foto)',
  ];

  return (
    <AbsoluteFill
      style={{
        backgroundColor: '#F8FAFC',
        fontFamily: 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
        justifyContent: 'center',
        alignItems: 'center',
        padding: '60px 100px',
        opacity: fadeIn,
      }}
    >
      <div
        style={{
          maxWidth: 1200,
          width: '100%',
          backgroundColor: '#FFFFFF',
          border: '1px solid #E2E8F0',
          borderRadius: 20,
          padding: '50px 60px',
          boxShadow: '0 8px 24px rgba(15, 23, 42, 0.06)',
          textAlign: 'center',
        }}
      >
        <div
          style={{
            display: 'inline-block',
            padding: '6px 18px',
            backgroundColor: '#ECFDF5',
            color: '#047857',
            border: '1px solid #A7F3D0',
            borderRadius: 999,
            fontSize: 18,
            fontWeight: 700,
            marginBottom: 20,
          }}
        >
          KESIMPULAN &amp; PENUTUP
        </div>
        <h2 style={{ fontSize: 48, fontWeight: 800, color: '#0F172A', margin: '0 0 12px 0' }}>
          {scene.title}
        </h2>
        <p style={{ fontSize: 22, color: '#475569', margin: '0 0 32px 0' }}>{scene.subtitle}</p>

        <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 16, textAlign: 'left', marginBottom: 36 }}>
          {points.map((pt) => (
            <div
              key={pt}
              style={{
                padding: '16px 20px',
                backgroundColor: '#F8FAFC',
                border: '1px solid #E2E8F0',
                borderRadius: 12,
                fontSize: 19,
                color: '#1E293B',
                fontWeight: 600,
              }}
            >
              ✓ {pt}
            </div>
          ))}
        </div>

        <div style={{ fontSize: 22, color: '#334155', fontWeight: 600 }}>
          ILMAN (231091750030) • Kelas 06SISE001 • Dosen: Bapak Leo Sandy, S.Kom., M.Kom.
        </div>
      </div>
    </AbsoluteFill>
  );
};

const ScreenshotSlide: React.FC<{ scene: SceneSlide }> = ({ scene }) => {
  const frame = useCurrentFrame();
  const durationFrames = (scene.endSec - scene.startSec) * FPS;

  const fadeIn = interpolate(frame, [0, 18], [0, 1], { extrapolateRight: 'clamp' });
  const fadeOut = interpolate(frame, [durationFrames - 15, durationFrames], [1, 0], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
  });

  const zoom = interpolate(frame, [0, durationFrames], [1.0, scene.focusZoom ?? 1.06], {
    extrapolateRight: 'clamp',
  });

  const hasSplit = Boolean(scene.imageSecondary && scene.splitAtSec);
  const splitFrame = hasSplit ? (scene.splitAtSec! - scene.startSec) * FPS : durationFrames + 1;
  const secondaryOpacity = hasSplit
    ? interpolate(frame, [splitFrame - 12, splitFrame + 12], [0, 1], {
        extrapolateLeft: 'clamp',
        extrapolateRight: 'clamp',
      })
    : 0;

  return (
    <AbsoluteFill
      style={{
        backgroundColor: '#F1F5F9',
        fontFamily: 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
        opacity: Math.min(fadeIn, fadeOut),
        padding: '32px 60px 100px 60px',
        display: 'flex',
        flexDirection: 'column',
      }}
    >
      {/* Header Bar */}
      <div
        style={{
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'space-between',
          marginBottom: 18,
        }}
      >
        <div>
          <span
            style={{
              display: 'inline-block',
              padding: '4px 12px',
              backgroundColor: '#DBEAFE',
              color: '#1E40AF',
              borderRadius: 6,
              fontSize: 15,
              fontWeight: 700,
              marginBottom: 6,
            }}
          >
            {scene.badge}
          </span>
          <h2 style={{ fontSize: 28, fontWeight: 800, color: '#0F172A', margin: 0 }}>{scene.title}</h2>
        </div>
        <div style={{ fontSize: 18, color: '#475569', maxWidth: 680, textAlign: 'right' }}>
          {scene.subtitle}
        </div>
      </div>

      {/* Browser Frame with Real Screenshot */}
      <div
        style={{
          flex: 1,
          backgroundColor: '#FFFFFF',
          borderRadius: 16,
          border: '1px solid #CBD5E1',
          boxShadow: '0 12px 32px rgba(15, 23, 42, 0.10)',
          overflow: 'hidden',
          display: 'flex',
          flexDirection: 'column',
        }}
      >
        {/* Browser Chrome */}
        <div
          style={{
            height: 38,
            backgroundColor: '#F8FAFC',
            borderBottom: '1px solid #E2E8F0',
            display: 'flex',
            alignItems: 'center',
            padding: '0 16px',
            gap: 8,
          }}
        >
          <span style={{ width: 11, height: 11, borderRadius: '50%', backgroundColor: '#EF4444' }} />
          <span style={{ width: 11, height: 11, borderRadius: '50%', backgroundColor: '#F59E0B' }} />
          <span style={{ width: 11, height: 11, borderRadius: '50%', backgroundColor: '#10B981' }} />
          <div
            style={{
              marginLeft: 16,
              backgroundColor: '#FFFFFF',
              border: '1px solid #E2E8F0',
              borderRadius: 6,
              padding: '3px 14px',
              fontSize: 13,
              color: '#64748B',
              width: 360,
            }}
          >
            http://127.0.0.1:8085 • SIWARGA RT 009
          </div>
        </div>

        {/* Image Viewport */}
        <div style={{ position: 'relative', flex: 1, overflow: 'hidden', backgroundColor: '#FFFFFF' }}>
          {scene.image && (
            <Img
              src={staticFile(scene.image)}
              style={{
                position: 'absolute',
                inset: 0,
                width: '100%',
                height: '100%',
                objectFit: 'contain',
                objectPosition: 'top center',
                transform: `scale(${zoom})`,
                transformOrigin: scene.focusOrigin ?? '50% 45%',
              }}
            />
          )}
          {scene.imageSecondary && (
            <Img
              src={staticFile(scene.imageSecondary)}
              style={{
                position: 'absolute',
                inset: 0,
                width: '100%',
                height: '100%',
                objectFit: 'contain',
                objectPosition: 'top center',
                opacity: secondaryOpacity,
                transform: `scale(${zoom})`,
                transformOrigin: scene.focusOrigin ?? '50% 45%',
              }}
            />
          )}
        </div>
      </div>
    </AbsoluteFill>
  );
};

export const SiwargaDemo: React.FC = () => {
  const frame = useCurrentFrame();
  const currentSec = frame / FPS;
  const activeCaption = CAPTIONS.find((c) => currentSec >= c.startSec && currentSec < c.endSec);
  const progressPct = (frame / TOTAL_FRAMES) * 100;

  return (
    <AbsoluteFill style={{ backgroundColor: '#F8FAFC' }}>
      <Audio src={staticFile('audio/bgm-ambient.mp3')} volume={0.35} />

      {SCENES.map((scene) => {
        const from = scene.startSec * FPS;
        const durationInFrames = (scene.endSec - scene.startSec) * FPS;
        return (
          <Sequence key={scene.id} from={from} durationInFrames={durationInFrames}>
            {scene.type === 'intro' && <IntroSlide scene={scene} />}
            {scene.type === 'outro' && <OutroSlide scene={scene} />}
            {scene.type === 'screenshot' && <ScreenshotSlide scene={scene} />}
          </Sequence>
        );
      })}

      {/* Bottom Caption Overlay */}
      {activeCaption && (
        <div
          style={{
            position: 'absolute',
            bottom: 26,
            left: 0,
            right: 0,
            display: 'flex',
            justifyContent: 'center',
            padding: '0 80px',
            pointerEvents: 'none',
          }}
        >
          <div
            style={{
              backgroundColor: 'rgba(15, 23, 42, 0.88)',
              color: '#FFFFFF',
              fontFamily: 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
              padding: '12px 26px',
              borderRadius: 10,
              fontSize: 22,
              fontWeight: 500,
              lineHeight: 1.35,
              textAlign: 'center',
              maxWidth: 1480,
              boxShadow: '0 4px 16px rgba(0,0,0,0.2)',
            }}
          >
            {activeCaption.text}
          </div>
        </div>
      )}

      {/* Subtle Bottom Progress Bar */}
      <div
        style={{
          position: 'absolute',
          bottom: 0,
          left: 0,
          height: 5,
          width: `${progressPct}%`,
          backgroundColor: '#2563EB',
        }}
      />
    </AbsoluteFill>
  );
};
