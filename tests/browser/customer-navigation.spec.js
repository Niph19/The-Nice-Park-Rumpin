import { expect, test } from '@playwright/test';

test('visitor navigation is available from the mobile calendar menu', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/login');
    await page.getByLabel('Email').fill('pengunjung2@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();

    await page.goto('/calendar');
    await expect(page.getByRole('heading', { name: 'Kalender ketersediaan kunjungan' })).toBeVisible();
    await page.getByText('Menu', { exact: true }).click();
    await expect(page.getByRole('link', { name: 'Riwayat pesanan' })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Permintaan sekolah' })).toBeVisible();
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);

    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Visit availability calendar' })).toBeVisible();
    await page.goto('/profile');
    await expect(page.getByRole('heading', { name: 'Visitor profile' })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeVisible();
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');
});
