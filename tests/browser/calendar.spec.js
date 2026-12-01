import { expect, test } from '@playwright/test';

test('visit calendar shows configured availability states and switches language on mobile', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/calendar?month=2027-01');

    await expect(page.getByRole('heading', { name: 'Kalender ketersediaan kunjungan' })).toBeVisible();
    await expect(page.locator('[data-date="2027-01-01"]')).toHaveAttribute('data-status', 'unconfigured');
    await expect(page.getByText('Pemesanan belum tersedia di halaman ini.')).toBeVisible();
    await expect.poll(() => page.getByRole('table').evaluate((table) => table.scrollWidth <= table.clientWidth)).toBe(true);

    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();

    await expect(page.getByRole('heading', { name: 'Visit availability calendar' })).toBeVisible();
    await expect(page.getByText('This page shows date availability only. Booking is not available on this page yet.')).toBeVisible();
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);
});
