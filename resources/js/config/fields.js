export const SECTIONS = [
    {
        key: 'pribadi',
        title: 'Data pribadi',
        shortTitle: 'Pribadi',
        description: 'Informasi dasar sesuai dokumen identitas Anda.',
        icon: 'pi pi-user',
        fields: [
            { name: 'nama', label: 'Nama lengkap', type: 'text', autocomplete: 'name', span: 2 },
            { name: 'hp', label: 'No. HP / WhatsApp', type: 'tel', placeholder: '0812 3456 7890' },
            { name: 'telp', label: 'No. telepon', type: 'tel', placeholder: 'Nomor telepon alternatif' },
            { name: 'tempat_lahir', label: 'Tempat lahir', type: 'text' },
            { name: 'tgl_lahir', label: 'Tanggal lahir', type: 'date' },
            { name: 'gender', label: 'Jenis kelamin', type: 'radio', options: 'gender', span: 2 },
            { name: 'status_pernikahan', label: 'Status pernikahan', type: 'select', options: 'status_pernikahan' },
            { name: 'golongan_darah', label: 'Golongan darah', type: 'select', options: 'golongan_darah' },
            { name: 'agama', label: 'Agama', type: 'select', options: 'agama' },
            { name: 'etnis', label: 'Etnis', type: 'select', options: 'etnis' },
            {
                name: 'ptkp',
                label: 'Status PTKP',
                type: 'select',
                options: 'ptkp',
                hint: 'TK = tidak kawin, K = kawin, angka menunjukkan jumlah tanggungan.',
                lockIf: { field: 'gender', value: 'Perempuan', set: 'TK0', note: 'Untuk pelamar perempuan, status PTKP otomatis TK/0.' },
            },
        ],
    },
    {
        key: 'kontak',
        title: 'Kontak darurat',
        shortTitle: 'Kontak',
        description: 'Dua orang terdekat yang dapat kami hubungi jika diperlukan.',
        icon: 'pi pi-phone',
        fields: [
            { name: 'nama_contact_darurat', label: 'Nama kontak 1', type: 'text' },
            { name: 'contact_darurat_1', label: 'No. HP kontak 1', type: 'tel' },
            { name: 'hubungan_1', label: 'Hubungan', type: 'text', placeholder: 'Contoh: Ayah' },
            { name: 'nama_contact_darurat_2', label: 'Nama kontak 2', type: 'text', newRow: true },
            { name: 'contact_darurat_2', label: 'No. HP kontak 2', type: 'tel' },
            { name: 'hubungan_2', label: 'Hubungan', type: 'text', placeholder: 'Contoh: Kakak' },
        ],
    },
    {
        key: 'identitas',
        title: 'Identitas & alamat',
        shortTitle: 'Identitas',
        description: 'Pastikan nomor identitas sama dengan dokumen yang diunggah.',
        icon: 'pi pi-id-card',
        fields: [
            { name: 'jenis_identitas', label: 'Jenis identitas', type: 'select', options: 'jenis_identitas' },
            {
                name: 'no_identitas',
                label: 'Nomor identitas',
                type: 'text',
                hint: 'KTP: 16 digit angka. Paspor: 6–12 huruf atau angka.',
            },
            { name: 'alamat_identitas', label: 'Alamat sesuai identitas', type: 'textarea', span: 2 },
            { name: 'alamat_tinggal_sekarang', label: 'Alamat tinggal sekarang', type: 'textarea', span: 2 },
        ],
    },
    {
        key: 'pendidikan',
        title: 'Pendidikan',
        shortTitle: 'Pendidikan',
        description: 'Pendidikan terakhir yang sedang atau sudah Anda tempuh.',
        icon: 'pi pi-graduation-cap',
        fields: [
            { name: 'pendidikan', label: 'Pendidikan terakhir', type: 'select', options: 'pendidikan', span: 2 },
            { name: 'jurusan', label: 'Jurusan', type: 'text', optional: true, schoolDetail: true },
            { name: 'nama_kampus', label: 'Nama sekolah / kampus', type: 'text', optional: true, schoolDetail: true },
        ],
    },
]

export const ALL_FIELDS = SECTIONS.flatMap((section) => section.fields)

export function emptyProfile() {
    return Object.fromEntries(ALL_FIELDS.map((field) => [field.name, '']))
}

export function profileFromUser(user = {}) {
    return Object.fromEntries(
        ALL_FIELDS.map((field) => {
            const value = user[field.name] ?? ''
            if (field.type === 'date' && value) {
                const [year, month, day] = String(value).slice(0, 10).split('-').map(Number)
                return [field.name, new Date(year, month - 1, day)]
            }
            return [field.name, value]
        }),
    )
}
