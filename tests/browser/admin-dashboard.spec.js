import { expect, test } from '@playwright/test';

test('admin and petugas dashboards render summary cards, bilingual toggle, and responsive layout on desktop and mobile', async ({ page, browser }, testInfo) => {
    await page.setViewportSize({ width: 1280, height: 800 });
    await page.goto('/management/login');
    await page.getByLabel('Email').fill('test@example.com');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();

    await expect(page).toHaveURL(/\/management$/);
    await expect(page.getByRole('heading', { name: 'Dashboard Admin' })).toBeVisible();
    await expect(page.getByText('Ringkasan pesanan')).toBeVisible();
    await expect(page.getByText('Pendapatan terverifikasi')).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Permintaan sekolah tertunda' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Pembayaran bermasalah terbaru' })).toBeVisible();

    const desktopOverflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(desktopOverflow).toBe(false);
    await page.screenshot({ path: testInfo.outputPath('admin-dashboard-desktop.png'), fullPage: true });

    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Admin Dashboard' })).toBeVisible();
    await expect(page.getByText('Order summary')).toBeVisible();
    await expect(page.getByText('Verified revenue')).toBeVisible();
    await page.getByRole('button', { name: 'Switch to Bahasa Indonesia' }).click();

    await page.setViewportSize({ width: 390, height: 844 });
    const mobileOverflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(mobileOverflow).toBe(false);
    await page.screenshot({ path: testInfo.outputPath('admin-dashboard-mobile.png'), fullPage: true });
    await page.getByText('Menu', { exact: true }).click();
    await expect(page.getByRole('link', { name: 'Akun petugas' })).toBeVisible();
    await page.getByText('Menu', { exact: true }).click();

    const petugasContext = await browser.newContext({ viewport: { width: 1280, height: 800 } });
    const petugasPage = await petugasContext.newPage();
    await petugasPage.goto('/management/login');
    await petugasPage.getByLabel('Email').fill('petugas@example.test');
    await petugasPage.getByLabel('Kata sandi').fill('password');
    await petugasPage.getByRole('button', { name: 'Masuk', exact: true }).click();

    await expect(petugasPage.getByRole('heading', { name: 'Dashboard Petugas' })).toBeVisible();
    await expect(petugasPage.getByRole('heading', { name: 'Pesanan hari ini' })).toBeVisible();
    await expect(petugasPage.getByRole('heading', { name: 'Permintaan sekolah tertunda' })).toBeVisible();
    await expect(petugasPage.getByRole('heading', { name: 'Pembayaran tertunda terbaru' })).toBeVisible();
    await expect(petugasPage.getByText('Pendapatan terverifikasi')).toHaveCount(0);

    const petugasDesktopOverflow = await petugasPage.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(petugasDesktopOverflow).toBe(false);
    await petugasPage.screenshot({ path: testInfo.outputPath('petugas-dashboard-desktop.png'), fullPage: true });

    await petugasPage.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(petugasPage.getByRole('heading', { name: 'Petugas Dashboard' })).toBeVisible();
    await expect(petugasPage.getByRole('heading', { name: "Today's orders" })).toBeVisible();
    await petugasPage.getByRole('button', { name: 'Switch to Bahasa Indonesia' }).click();

    await petugasPage.setViewportSize({ width: 390, height: 844 });
    const petugasMobileOverflow = await petugasPage.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(petugasMobileOverflow).toBe(false);
    await petugasPage.screenshot({ path: testInfo.outputPath('petugas-dashboard-mobile.png'), fullPage: true });
    await petugasPage.getByText('Menu', { exact: true }).click();
    await expect(petugasPage.getByRole('link', { name: 'Validasi tiket' })).toBeVisible();

    await petugasContext.close();
});
