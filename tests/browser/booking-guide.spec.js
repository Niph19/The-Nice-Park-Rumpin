import { expect, test } from '@playwright/test';

test('public information page switches languages without overflowing on mobile', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/');
    await expect(page.getByRole('heading', { name: 'Informasi yang perlu kamu tahu.' })).toBeVisible();
    const operatingHours = page.locator('#informasi article').first().locator('p');
    const englishHours = await operatingHours.getAttribute('data-en');
    expect(englishHours).toBeTruthy();
    await page.getByRole('button', { name: 'Switch to English' }).click();
    await expect(page.getByRole('heading', { name: 'Information to help you plan.' })).toBeVisible();
    await expect(operatingHours).toHaveText(englishHours);
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');
    await page.setViewportSize({ width: 390, height: 844 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth)).toBe(false);
});

test('admin content page exposes bilingual fields and a working language switch', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/management/login');
    await page.getByLabel('Email').fill('test@example.com');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();
    await page.goto('/management/content');
    await expect(page.getByRole('heading', { name: 'Informasi wisata dan FAQ' })).toBeVisible();
    await expect(page.getByLabel('Jam operasional (Indonesia)')).toBeVisible();
    await expect(page.getByLabel('Jam operasional (English)')).toBeVisible();
    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Park information and FAQs' })).toBeVisible();
    await page.setViewportSize({ width: 390, height: 844 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth)).toBe(false);
});

test('visitor guide explains the booking flow and supports English on mobile', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/guide');
    await expect(page.getByRole('heading', { name: 'Panduan pemesanan' })).toBeVisible();
    const question = page.locator('details summary').first();
    const englishQuestion = (await question.count()) > 0 ? await question.getAttribute('data-en') : null;
    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Booking guide' })).toBeVisible();
    if (englishQuestion) {
        await expect(question).toHaveText(englishQuestion);
    } else {
        await expect(page.getByText('No FAQs yet.')).toBeVisible();
    }
    await page.setViewportSize({ width: 390, height: 844 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth)).toBe(false);
});
