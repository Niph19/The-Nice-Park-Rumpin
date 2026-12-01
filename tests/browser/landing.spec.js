import { expect, test } from '@playwright/test';

test('landing page renders and language toggle translates the page', async ({ page }) => {
    await page.setViewportSize({ width: 1440, height: 1000 });
    await page.goto('/');
    await expect(page.getByRole('heading', { name: 'Ruang untuk bermain, beristirahat, dan menikmati hari.' })).toBeVisible();
    await page.getByRole('button', { name: 'Switch to English' }).click();
    await expect(page.getByRole('heading', { name: 'Room to play, unwind, and enjoy the day.' })).toBeVisible();
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');

    await page.setViewportSize({ width: 390, height: 844 });
    await expect(page.getByRole('heading', { name: 'Room to play, unwind, and enjoy the day.' })).toBeVisible();
    const overflow = await page.locator('body').evaluate((body) => [...body.querySelectorAll('*')]
        .map((element) => ({ tag: element.tagName, text: element.textContent.trim().slice(0, 50), width: element.getBoundingClientRect().width, left: element.getBoundingClientRect().left }))
        .filter((element) => element.width > 390 || element.left < -1 || element.left + element.width > 391)
        .sort((a, b) => b.width - a.width)
        .slice(0, 8));
    expect(overflow).toEqual([]);
});
