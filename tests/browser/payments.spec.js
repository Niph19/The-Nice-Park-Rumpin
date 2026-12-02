import { expect, test } from '@playwright/test';

test('visitor uses Snap and browser callbacks leave the order awaiting server verification', async ({ page }) => {
    await page.route('**/snap/snap.js*', (route) => route.fulfill({
        contentType: 'text/javascript',
        body: 'window.snap = { pay: (token, callbacks) => { window.__snapToken = token; window.__snapCallbacks = callbacks; } };',
    }));
    await page.goto('/login');
    await page.getByLabel('Email').fill('pengunjung@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();

    const postRequests = [];
    page.on('request', (request) => {
        if (request.method() === 'POST') postRequests.push(request.url());
    });
    await page.goto('/payments/1');
    await page.setViewportSize({ width: 390, height: 844 });
    await expect(page.getByRole('heading', { name: 'Selesaikan pembayaran' })).toBeVisible();
    await expect(page.getByText('Batas waktu pembayaran:')).toBeVisible();
    await expect(page.getByText(/\d{2}\/\d{2}\/\d{4} \d{2}:\d{2} WIB/)).toBeVisible();
    await page.getByRole('button', { name: 'Pilih metode pembayaran' }).click();

    await page.evaluate(() => window.__snapCallbacks.onPending());
    await expect(page.locator('#payment-message')).toContainText('Midtrans melaporkan pembayaran masih menunggu');
    await page.evaluate(() => window.__snapCallbacks.onError());
    await expect(page.locator('#payment-message')).toContainText('Midtrans melaporkan pembayaran belum berhasil');
    await page.evaluate(() => window.__snapCallbacks.onSuccess());
    await expect(page.locator('#payment-message')).toContainText('Midtrans melaporkan pembayaran berhasil');
    await expect.poll(() => page.evaluate(() => window.__snapToken)).toBe('sandbox-snap-token');
    await page.evaluate(() => window.__snapCallbacks.onClose());
    await expect(page.locator('#payment-message')).toContainText('Halaman pembayaran ditutup');
    expect(postRequests).toEqual([]);

    await page.getByRole('link', { name: 'Kembali ke pesanan' }).click();
    await expect(page.locator('dd').filter({ hasText: 'Menunggu pembayaran' })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Bayar sekarang' })).toBeVisible();
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);
});
