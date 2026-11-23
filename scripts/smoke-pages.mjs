import { chromium } from 'playwright';

async function runSmokeTests() {
  const browser = await chromium.launch({
    executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    headless: true
  });
  const context = await browser.newContext({ viewport: { width: 390, height: 844 } });
  const page = await context.newPage();

  const consoleErrors = [];
  const pageErrors = [];

  page.on('console', msg => {
    if (msg.type() === 'error') {
      const text = msg.text();
      // Ignore favicon 404
      if (!text.includes('favicon.ico')) {
        consoleErrors.push(text);
      }
    }
  });

  page.on('pageerror', err => {
    pageErrors.push(err.message);
  });

  const baseUrl = 'http://127.0.0.1:8000';
  await page.goto(baseUrl, { waitUntil: 'networkidle' });

  const pages = [
    { name: 'home', checkSelector: '#page-home .hero' },
    { name: 'hiragana', checkSelector: '#hiragana-learn-mode .char-card', minCount: 10 },
    { name: 'katakana', checkSelector: '#katakana-learn-mode .char-card', minCount: 10 },
    { name: 'vocabulary', checkSelector: '#vocab-list-container .vocab-item, .vocab-card', minCount: 5 },
    { name: 'materi', checkSelector: '#materi-catalog-view', minCount: 1 },
    { name: 'games', checkSelector: '#game-menu-view, .game-card', minCount: 1 }
  ];

  for (const p of pages) {
    await page.evaluate((name) => showPage(name), p.name);
    await page.waitForTimeout(300);

    const count = await page.$$eval(p.checkSelector, els => els.length);
    if (p.minCount && count < p.minCount) {
      console.error(`[FAIL] Page ${p.name} container empty or count too low: ${count} < ${p.minCount}`);
      await browser.close();
      process.exit(1);
    }
    console.log(`[PASS] Page ${p.name} loaded successfully (selector count: ${count})`);
  }

  // Check /guru
  await page.goto(`${baseUrl}/guru`, { waitUntil: 'networkidle' });
  const guruTitle = await page.title();
  if (!guruTitle) {
    console.error('[FAIL] guru.html title empty');
    await browser.close();
    process.exit(1);
  }
  console.log(`[PASS] guru.html loaded: "${guruTitle}"`);

  if (consoleErrors.length > 0 || pageErrors.length > 0) {
    console.error('[FAIL] Console or page errors detected:');
    console.error('Console errors:', consoleErrors);
    console.error('Page errors:', pageErrors);
    await browser.close();
    process.exit(1);
  }

  console.log('[SUCCESS] All smoke tests passed with 0 console/page errors!');
  await browser.close();
}

runSmokeTests().catch(err => {
  console.error('[FATAL]', err);
  process.exit(1);
});
