import { expect, test } from '@playwright/test';

test('visitor submits a school request, gets approval, and sees its payment deadline on mobile', async ({ page, browser }, testInfo) => {
    const schoolName = `SMP QA ${Date.now()}`;
    const visitDate = new Date();
    visitDate.setDate(visitDate.getDate() + 60);
    const visitDateValue = [visitDate.getFullYear(), String(visitDate.getMonth() + 1).padStart(2, '0'), String(visitDate.getDate()).padStart(2, '0')].join('-');
    const visitDateLabel = [String(visitDate.getDate()).padStart(2, '0'), String(visitDate.getMonth() + 1).padStart(2, '0'), visitDate.getFullYear()].join('/');
    await page.setViewportSize({ width: 390, height: 844 });

    const adminContext = await browser.newContext();
    const adminPage = await adminContext.newPage();
    await adminPage.goto('/management/login');
    await adminPage.getByLabel('Email').fill('test@example.com');
    await adminPage.getByLabel('Kata sandi').fill('password');
    await adminPage.getByRole('button', { name: 'Masuk', exact: true }).click();
    await adminPage.goto('/management/quotas');
    const existingQuota = adminPage.locator('tbody tr').filter({ hasText: visitDateLabel });
    if (await existingQuota.count() === 0) {
        await adminPage.getByLabel('Tanggal kunjungan').fill(visitDateValue);
        await adminPage.getByLabel('Kapasitas peserta').fill('100');
        await adminPage.getByRole('button', { name: 'Simpan tanggal' }).click();
        await expect(adminPage.getByRole('status')).toContainText('Kuota tanggal berhasil ditambahkan.');
    } else {
        await existingQuota.locator('input[name="quota"]').fill('100000');
        const isClosed = existingQuota.locator('input[type="checkbox"][name="is_closed"]');
        if (await isClosed.isChecked()) {
            await isClosed.uncheck();
        }
        await existingQuota.getByRole('button', { name: 'Simpan perubahan' }).click();
        await expect(adminPage.getByRole('status')).toContainText('Kuota tanggal berhasil diperbarui.');
    }
    await adminContext.close();

    await page.goto('/login');
    await page.getByLabel('Email').fill('pengunjung@example.test');
    await page.getByLabel('Kata sandi').fill('password');
    await page.getByRole('button', { name: 'Masuk', exact: true }).click();

    await page.goto('/catalog/3');
    await page.getByRole('link', { name: 'Ajukan paket sekolah' }).click();
    await expect(page.getByRole('heading', { name: 'Ajukan permintaan kunjungan' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('school-request-form-mobile.png'), fullPage: true });

    await page.getByLabel('Nama sekolah').fill(schoolName);
    await page.getByLabel('Nama penanggung jawab').fill('Budi');
    await page.getByLabel('Nomor kontak').fill('081234567890');
    await page.getByLabel('Tanggal kunjungan').fill(visitDateValue);
    await page.getByLabel('Jumlah peserta').fill('30');
    await page.getByRole('button', { name: 'Kirim permintaan' }).click();

    await expect(page.getByRole('heading', { name: 'Permintaan paket sekolah' })).toBeVisible();
    await expect(page.locator('article').filter({ hasText: schoolName }).first()).toBeVisible();
    await expect(page.getByText('Diajukan', { exact: true }).first()).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('school-request-status-mobile.png') });

    const staffContext = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const staffPage = await staffContext.newPage();
    await staffPage.goto('/management/login');
    await staffPage.getByLabel('Email').fill('petugas@example.test');
    await staffPage.getByLabel('Kata sandi').fill('password');
    await staffPage.getByRole('button', { name: 'Masuk', exact: true }).click();
    await staffPage.goto('/management/school-requests');
    await staffPage.locator('article').filter({ hasText: schoolName }).getByRole('link', { name: 'Buka permintaan' }).click();
    await staffPage.getByRole('button', { name: 'Mulai meninjau' }).click();
    await staffPage.getByRole('button', { name: 'Setujui dan buat order' }).click();
    await expect(staffPage.locator('span[data-id="Disetujui"]').first()).toBeVisible();

    await page.goto('/school-requests');
    await page.locator('article').filter({ hasText: schoolName }).getByRole('link', { name: 'Lihat pesanan' }).click();
    await expect(page.getByRole('heading', { name: 'Detail pesanan' })).toBeVisible();
    await expect(page.getByText('Jumlah peserta')).toBeVisible();
    await expect(page.getByText('Harga per peserta')).toBeVisible();
    await expect(page.getByText('Batas pembayaran:')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Lanjutkan pembayaran' })).toBeVisible();
    await page.screenshot({ path: testInfo.outputPath('approved-school-order-mobile.png'), fullPage: true });
    await page.getByRole('button', { name: 'Ganti bahasa ke English' }).click();
    await expect(page.getByText('Participants')).toBeVisible();
    await expect(page.getByText('Price per participant')).toBeVisible();
    await expect(page.getByText('Payment deadline:')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Continue to payment' })).toBeVisible();
    await staffContext.close();

    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth)).toBe(true);
});
