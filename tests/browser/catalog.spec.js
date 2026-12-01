import { expect, test } from '@playwright/test';

test('catalog renders active tickets and translates its visitor information', async ({ page }) => {
    await page.goto('/catalog');
    await expect(page.getByRole('heading', { name: 'Pilih tiket atau paket kunjungan.' })).toBeVisible();
    await page.getByRole('button', { name: 'Switch to English' }).click();
    await expect(page.getByRole('heading', { name: 'Choose an admission ticket or package.' })).toBeVisible();
    await expect(page.getByText('All ticket categories follow the general admission facility access policy. Prices are determined by the visit date.')).toBeVisible();
});
