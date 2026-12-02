import { expect, test } from '@playwright/test';

test('visitor creates an order and opens its history and details on mobile', async ({ page, browser }, testInfo) => {
    await page.setViewportSize({ width: 390, height: 844 });
    const adminContext = await browser.newContext();
    const adminPage = await adminContext.newPage();
    await adminPage.goto('/management/login');
    await adminPage.getByLabel('Email').fill('test@example.com');
    await adminPage.getByLabel('Kata sandi').fill('password');
    await adminPage.getByRole('button', { name: 'Masuk', exact: true }).click();
    await adminPage.goto('/management/quotas');
    const orderQuota = adminPage.locator('tbody tr').filter({ hasText: '05/01/2027' });
    if (await orderQuota.count() === 0) {
        await adminPage.getByLabel('Tanggal kunjungan').fill('2027-01-05');
        await adminPage.getByLabel('Kapasitas peserta').fill('100');
        await adminPage.getByRole('button', { name: 'Simpan tanggal' }).click();
        await expect(adminPage.getByRole('status')).toContainText('Kuota tanggal berhasil ditambahkan.');
    } else {
        await orderQuota.locator('input[name="quota"]').fill('100000');
        const isClosed = orderQuota.locator('input[type="checkbox"][name="is_closed"]');
        if (await isClosed.isChecked()) {
            await isClosed.uncheck();
        }
        await orderQuota.getByRole('button', { name: 'Simpan perubahan' }).click();
        await expect(adminPage.getByRole('status')).toContainText('Kuota tanggal berhasil diperbarui.');
    }
    await adminContext.close();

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

    await expect(page.getByRole('heading', { name: 'Detail pesanan' })).toBeVisible();
    await expect(page.locator('dd').filter({ hasText: /60\.000/ })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Lanjutkan pembayaran' })).toBeVisible();
    const bookingCode = (await page.getByText(/Kode pesanan: TNP-/).textContent())?.replace('Kode pesanan: ', '');
    expect(bookingCode).toBeTruthy();
    await page.getByRole('link', { name: 'Kembali ke riwayat pesanan' }).click();
    await expect(page.getByRole('heading', { name: 'Riwayat pesanan' })).toBeVisible();
    await expect(page.getByText(bookingCode ?? '', { exact: true })).toBeVisible();
    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByRole('heading', { name: 'Order history' })).toBeVisible();
    await expect(page.locator('article').filter({ hasText: bookingCode ?? '' }).getByRole('link', { name: 'View order details' })).toBeVisible();
    await page.getByRole('button', { name: 'Switch to Bahasa Indonesia' }).click();
    await expect(page.getByRole('heading', { name: 'Riwayat pesanan' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('order-history-mobile.png'), fullPage: true });
    await page.locator('article').filter({ hasText: bookingCode ?? '' }).getByRole('link', { name: 'Lihat detail pesanan' }).click();
    await expect(page.getByRole('heading', { name: 'Detail pesanan' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('order-detail-mobile.png'), fullPage: true });
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);
});
