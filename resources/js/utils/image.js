const ACCEPTED_TYPES = ['image/jpeg', 'image/png', 'image/webp']

export async function compressImage(file, { maxSide = 1600, quality = 0.86 } = {}) {
    if (!ACCEPTED_TYPES.includes(file.type)) {
        throw new Error('Gunakan gambar JPG, PNG, atau WebP.')
    }

    try {
        const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' })
        const scale = Math.min(1, maxSide / Math.max(bitmap.width, bitmap.height))
        const width = Math.max(1, Math.round(bitmap.width * scale))
        const height = Math.max(1, Math.round(bitmap.height * scale))
        const canvas = document.createElement('canvas')
        canvas.width = width
        canvas.height = height
        const context = canvas.getContext('2d')
        context.fillStyle = '#ffffff'
        context.fillRect(0, 0, width, height)
        context.drawImage(bitmap, 0, 0, width, height)
        bitmap.close?.()

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality))
        if (!blob) throw new Error('Gambar tidak dapat diproses.')
        if (scale === 1 && blob.size >= file.size) return file

        return new File([blob], `${file.name.replace(/\.[^.]+$/, '') || 'foto'}.jpg`, {
            type: 'image/jpeg',
        })
    } catch {
        return file
    }
}

export function formatBytes(bytes) {
    if (bytes < 1024) return `${bytes} B`
    if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`
    return `${(bytes / 1024 / 1024).toFixed(1)} MB`
}
