import { expect, test } from '@playwright/test';

test('petugas can open the ticket validation form in Indonesian and English on mobile', async ({ page }, testInfo) => {
    await page.goto('/management/login');
    await page.getByLabel('Email').fill('petugas@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();
    await page.goto('/management/tickets/validate');

    await expect(page.getByRole('heading', { name: 'Validasi e-ticket' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('ticket-validation-desktop.png'), fullPage: true });
    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'E-ticket validation' })).toBeVisible();
    await page.setViewportSize({ width: 390, height: 844 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth)).toBe(false);
    await page.screenshot({ path: testInfo.outputPath('ticket-validation-mobile.png'), fullPage: true });
});
