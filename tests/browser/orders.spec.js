import { expect, test } from '@playwright/test';

test('visitor creates a general ticket order from the calendar and sees its server total', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/login');
    await page.getByLabel('Email').fill('pengunjung2@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();
    await expect(page).not.toHaveURL(/\/login$/);

    await page.goto('/catalog/1');
    await page.getByRole('link', { name: 'Pilih tanggal kunjungan' }).click();
    await page.getByRole('link', { name: 'Bulan berikutnya →' }).click();
    await page.locator('[data-date="2027-01-05"][data-status="available"]').click();

    await expect(page.getByRole('heading', { name: 'Pesan tiket umum' })).toBeVisible();
    await expect(page.locator('#unit-price')).toHaveText('Rp30.000');
    await page.getByLabel('Jumlah tiket').fill('2');
    await expect(page.locator('#summary-total')).toHaveText(/Rp\s?60\.000/);
    await page.getByRole('button', { name: 'Buat pesanan' }).click();

    await expect(page.getByRole('heading', { name: 'Ringkasan pesanan' })).toBeVisible();
    await expect(page.locator('dd').filter({ hasText: /60\.000/ })).toBeVisible();
    await expect(page.getByText('Pembayaran belum tersedia.', { exact: false })).toBeVisible();
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);
});
