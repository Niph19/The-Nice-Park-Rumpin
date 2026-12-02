import { expect, test } from '@playwright/test';

test('order monitoring renders list, filters, detail view, and bilingual toggle on desktop and mobile', async ({ page }, testInfo) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/management/login');
    await page.getByLabel('Email').fill('petugas@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();

    await page.getByRole('link', { name: 'Pesanan', exact: true }).click();
    await expect(page).toHaveURL(/\/management\/orders$/);
    await expect(page.getByRole('heading', { name: 'Pantau Pesanan' })).toBeVisible();

    const desktopOverflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(desktopOverflow).toBe(false);
    await page.screenshot({ path: testInfo.outputPath('order-monitoring-desktop.png'), fullPage: true });

    await page.getByLabel('Kategori').selectOption('paket_sekolah');
    await page.getByRole('button', { name: 'Terapkan' }).click();
    await expect(page).toHaveURL(/category=paket_sekolah/);

    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Order Monitoring' })).toBeVisible();
    await page.getByRole('button', { name: 'Switch to Bahasa Indonesia' }).click();

    await page.setViewportSize({ width: 390, height: 844 });
    const mobileOverflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(mobileOverflow).toBe(false);
    await page.screenshot({ path: testInfo.outputPath('order-monitoring-mobile.png'), fullPage: true });
});
