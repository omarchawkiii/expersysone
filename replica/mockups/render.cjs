// Usage: node render.cjs <output-dir> [--stills-only]   (needs playwright-core, Chrome and ffmpeg)
const { chromium } = require('playwright-core');
const { execFileSync } = require('child_process');
const fs = require('fs'), os = require('os'), path = require('path');
const { pathToFileURL } = require('url');

const stills = ['tms-dashboard', 'tms-screens', 'tms-macros', 'power-control', 'power-jobs', 'noc-dashboard', 'noc-planner', 'noc-builder', 'noc-playback', 'noc-transfer', 'cms-cpls', 'cms-spls', 'cms-kdms'];
const videos = { 'tms-alerts': 6, 'tms-scheduler': 5, 'tms-session': 6, 'tms-library': 6 };
const out = process.argv[2];

(async () => {
  const browser = await chromium.launch({ channel: 'chrome' });
  const url = (s, t) => `${pathToFileURL(path.join(__dirname, 'mockups.html'))}?s=${s}&t=${t}`;
  const errors = [];

  const still = await browser.newPage({ viewport: { width: 1600, height: 800 }, deviceScaleFactor: 1.25 });
  still.on('pageerror', (e) => errors.push(e.message));
  for (const name of [...stills, ...Object.keys(videos)]) {
    await still.goto(url(name, videos[name] ? 0.55 : 0.2));
    const png = path.join(os.tmpdir(), `shot-${name}.png`);
    await still.screenshot({ path: png });
    execFileSync('ffmpeg', ['-loglevel', 'error', '-y', '-i', png, '-quality', '90', path.join(out, `shot-${name}.webp`)]);
    fs.rmSync(png);
  }

  if (!process.argv.includes('--stills-only')) {
    const page = await browser.newPage({ viewport: { width: 1600, height: 800 } });
    for (const [name, seconds] of Object.entries(videos)) {
      const frames = fs.mkdtempSync(path.join(os.tmpdir(), 'frames-'));
      const total = seconds * 15;
      await page.goto(url(name, 0));
      for (let i = 0; i < total; i++) {
        await page.goto(url(name, i / total));
        await page.screenshot({ path: path.join(frames, `${String(i).padStart(4, '0')}.jpg`), quality: 92 });
      }
      execFileSync('ffmpeg', ['-loglevel', 'error', '-y', '-framerate', '15', '-i', path.join(frames, '%04d.jpg'), '-movflags', '+faststart', '-pix_fmt', 'yuv420p', '-c:v', 'libx264', '-crf', '25', path.join(out, `shot-${name}.mp4`)]);
      fs.rmSync(frames, { recursive: true });
    }
  }
  console.log(errors.join('\n') || 'no errors');
  await browser.close();
})();
