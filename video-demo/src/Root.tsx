import React from 'react';
import { Composition } from 'remotion';
import { SiwargaDemo } from './SiwargaDemo';
import { FPS, TOTAL_FRAMES } from './timelineData';

export const RemotionRoot: React.FC = () => {
  return (
    <Composition
      id="SiwargaDemo"
      component={SiwargaDemo}
      durationInFrames={TOTAL_FRAMES}
      fps={FPS}
      width={1920}
      height={1080}
    />
  );
};
