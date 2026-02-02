import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    vus: 20,
    duration: '10s',
};

const BASE_URL = 'https://key-singular-foal.ngrok-free.app';

export default function () {
    let loginParams = {
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    };

    let loginData = {
        username: 'admin',
        password: 'admin123',
    };

    let loginRes = http.post(`${BASE_URL}/login`, loginData, loginParams);

    check(loginRes, {
        'auth success': (r) => r.status === 200 || r.status === 302,
    });

    const url = `${BASE_URL}/transaksi`;
    const payload = JSON.stringify({
        barang_id: 1,
        tipe_transaksi: 'keluar',
        jumlah: 1,
    });

    const params = {
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    };

    const res = http.post(url, payload, params);

    check(res, {
        'status ok': (r) => r.status === 200 || r.status === 302,
        'accurate stock': (r) => !r.body.includes('Stok tidak mencukupi'),
        'no deadlock': (r) => r.status !== 500,
    });

    sleep(0.1);
}
