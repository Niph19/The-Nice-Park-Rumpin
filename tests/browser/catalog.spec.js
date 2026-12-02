import { expect, test } from '@playwright/test';

test('catalog and detail render active tickets and translate product content to English', async ({ page }) => {
    await page.goto('/catalog');
    await expect(page.getByRole('heading', { name: 'Pilih tiket atau paket kunjungan.' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Paket Rombongan' })).toBeVisible();

    await page.getByRole('button', { name: 'Switch to English' }).click();
    await expect(page.getByRole('heading', { name: 'Choose an admission ticket or package.' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Group Package' })).toBeVisible();
    await expect(page.getByText('Package for general groups. Access to all facilities follows the general admission policy.')).toBeVisible();
    await expect(page.getByText('All ticket categories follow the general admission facility access policy. Prices are determined by the visit date.')).toBeVisible();

    await page.getByRole('link', { name: 'View details' }).first().click();
    await expect(page.getByRole('heading', { name: 'Tiket Umum' })).toBeVisible();
    await page.getByRole('button', { name: 'Switch to English' }).click();
    await expect(page.getByRole('heading', { name: 'General Admission Ticket' })).toBeVisible();
    await expect(page.getByText('Park admission ticket for demonstration data.')).toBeVisible();
});
