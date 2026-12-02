import { expect, test } from '@playwright/test';

test('petugas can view payment statuses in English and on mobile', async ({ page }, testInfo) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/management/login');
    await page.getByLabel('Email').fill('petugas@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();
    await page.goto('/management/payments');

    await expect(page.getByRole('heading', { name: 'Pantau Pembayaran' })).toBeVisible();
    await expect(page.getByRole('columnheader', { name: 'Status pembayaran' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('payment-monitoring-desktop.png'), fullPage: true });

    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Payment Monitoring' })).toBeVisible();
    await page.setViewportSize({ width: 390, height: 844 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth)).toBe(false);
    await page.screenshot({ path: testInfo.outputPath('payment-monitoring-mobile.png'), fullPage: true });
});
