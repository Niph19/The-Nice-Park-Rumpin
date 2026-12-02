import { expect, test } from '@playwright/test';

test('visitor submits a school request and sees its status on mobile', async ({ page }, testInfo) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/login');
    await page.getByLabel('Email').fill('pengunjung@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();

    await page.goto('/catalog/3');
    await page.getByRole('link', { name: 'Ajukan paket sekolah' }).click();
    await expect(page.getByRole('heading', { name: 'Ajukan permintaan kunjungan' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('school-request-form-mobile.png'), fullPage: true });

    await page.getByLabel('Nama sekolah').fill('SMP Contoh');
    await page.getByLabel('Nama penanggung jawab').fill('Budi');
    await page.getByLabel('Nomor kontak').fill('081234567890');
    await page.getByLabel('Tanggal kunjungan').fill('2027-01-05');
    await page.getByLabel('Jumlah peserta').fill('30');
    await page.getByRole('button', { name: 'Kirim permintaan' }).click();

    await expect(page.getByRole('heading', { name: 'Permintaan paket sekolah' })).toBeVisible();
    await expect(page.locator('article').filter({ hasText: 'SMP Contoh' }).first()).toBeVisible();
    await expect(page.getByText('Diajukan', { exact: true }).first()).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('school-request-status-mobile.png') });
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);
});
