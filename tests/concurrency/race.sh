#!/usr/bin/env bash
# Uji rebutan stok terakhir dan klik dobel dengan proses yang berjalan bersamaan.
# Jalankan dari root project: bash tests/concurrency/race.sh
# Di MySQL: DB_CONNECTION=mysql DB_DATABASE=stok-gudang-test bash tests/concurrency/race.sh
#   (database itu dikosongkan; host/port/user/password diambil dari .env)
set -e
cd "$(dirname "$0")/../.."
RACE="php tests/concurrency/race.php"

echo "== Skenario 1: 10 petugas mengeluarkan 1 barang bersamaan, stok hanya 3 =="
$RACE setup 3
for i in $(seq 1 10); do $RACE out "key-$i" & done | sort | uniq -c
wait
$RACE report
echo "Harapan: 3 berhasil, 7 ditolak, stok akhir 0."
echo

echo "== Skenario 2: tombol Simpan terkirim 10 kali bersamaan (key sama), stok 5 =="
$RACE setup 5
for i in $(seq 1 10); do $RACE out "key-sama" & done | sort | uniq -c
wait
$RACE report
echo "Harapan: 1 berhasil, 9 duplikat, stok akhir 4."

rm -f database/race.sqlite
