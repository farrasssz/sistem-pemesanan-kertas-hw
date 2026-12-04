@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const MAX_BYTES = 2 * 1024 * 1024;

            function ukuranTeks(bytes) {
                if (bytes >= 1024 * 1024) {
                    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                }

                return Math.ceil(bytes / 1024) + ' KB';
            }

            function kompresGambar(file) {
                return new Promise(function (resolve, reject) {
                    const gambar = new Image();
                    const url = URL.createObjectURL(file);

                    gambar.onload = function () {
                        URL.revokeObjectURL(url);

                        const maxDimensi = 1600;
                        let lebar = gambar.naturalWidth;
                        let tinggi = gambar.naturalHeight;

                        if (lebar > maxDimensi || tinggi > maxDimensi) {
                            const skala = Math.min(maxDimensi / lebar, maxDimensi / tinggi);
                            lebar = Math.round(lebar * skala);
                            tinggi = Math.round(tinggi * skala);
                        }

                        const canvas = document.createElement('canvas');
                        canvas.width = lebar;
                        canvas.height = tinggi;

                        const konteks = canvas.getContext('2d');
                        konteks.fillStyle = '#ffffff';
                        konteks.fillRect(0, 0, lebar, tinggi);
                        konteks.drawImage(gambar, 0, 0, lebar, tinggi);

                        canvas.toBlob(function (blob) {
                            if (!blob) {
                                reject(new Error('Gagal mengompres gambar.'));
                                return;
                            }

                            const namaBaru = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                            resolve(new File([blob], namaBaru, {
                                type: 'image/jpeg',
                                lastModified: Date.now(),
                            }));
                        }, 'image/jpeg', 0.85);
                    };

                    gambar.onerror = function () {
                        URL.revokeObjectURL(url);
                        reject(new Error('File gambar tidak dapat dibaca.'));
                    };

                    gambar.src = url;
                });
            }

            document.querySelectorAll('input[name="bukti_transfer"]').forEach(function (input) {
                if (input.dataset.kompresTerpasang === '1') {
                    return;
                }

                input.dataset.kompresTerpasang = '1';

                const info = document.createElement('small');
                info.className = 'd-block mt-1 upload-info';
                input.insertAdjacentElement('afterend', info);

                input.addEventListener('change', async function () {
                    info.className = 'd-block mt-1 upload-info text-gray-600';
                    info.textContent = '';

                    const file = input.files[0];

                    if (!file) {
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        input.value = '';
                        info.className = 'd-block mt-1 upload-info text-danger';
                        info.textContent = 'File harus berupa gambar JPG, JPEG, atau PNG.';
                        return;
                    }

                    if (file.size <= MAX_BYTES) {
                        info.textContent = 'Ukuran file: ' + ukuranTeks(file.size) + ' (OK).';
                        return;
                    }

                    info.textContent = 'Ukuran ' + ukuranTeks(file.size) + ', mengompres otomatis...';

                    try {
                        const hasil = await kompresGambar(file);

                        if (hasil.size > MAX_BYTES) {
                            input.value = '';
                            info.className = 'd-block mt-1 upload-info text-danger';
                            info.textContent = 'Gambar masih lebih dari 2 MB setelah dikompres. Silakan pilih gambar lain.';
                            return;
                        }

                        const transfer = new DataTransfer();
                        transfer.items.add(hasil);
                        input.files = transfer.files;

                        info.className = 'd-block mt-1 upload-info text-success';
                        info.textContent = 'Gambar dikompres otomatis menjadi ' + ukuranTeks(hasil.size) + ' dan siap diunggah.';
                    } catch (error) {
                        input.value = '';
                        info.className = 'd-block mt-1 upload-info text-danger';
                        info.textContent = 'Gagal mengompres gambar. Silakan pilih file lain.';
                    }
                });
            });
        });
    </script>
@endpush
