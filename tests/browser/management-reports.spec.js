import { expect, test } from '@playwright/test';

test('admin can view reports and download the selected period as PDF', async ({ page }) => {
    await page.goto('/management/login');
    await page.getByLabel('Email').fill('test@example.com');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();
    await expect(page).toHaveURL(/\/management$/);
    await page.goto('/management/reports');
    await expect(page.getByRole('heading', { name: 'Laporan pesanan dan keuangan' })).toBeVisible();
    await page.getByLabel('Bulan (kosongkan untuk laporan tahunan)').selectOption('1');
    await page.getByRole('button', { name: 'Tampilkan' }).click();
    const download = page.waitForEvent('download');
    await page.getByRole('link', { name: 'Unduh PDF' }).click();
    expect((await download).suggestedFilename()).toMatch(/laporan-pesanan-\d{4}-01\.pdf/);
});
