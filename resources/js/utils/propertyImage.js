export function getPropertyImage(property) {
    const savedImage =
        property?.images?.[0]?.image_path ??
        property?.images?.[0]?.path ??
        property?.image_path ??
        null;

    if (savedImage) {
        if (
            savedImage.startsWith('http://') ||
            savedImage.startsWith('https://') ||
            savedImage.startsWith('/storage/')
        ) {
            return savedImage;
        }

        return `/storage/${savedImage}`;
    }

    const type = String(property?.type ?? '').trim();

    const defaultImages = {
        شقة: '/images/properties/apartment.jpg',
        فيلا: '/images/properties/villa.jpg',
        أرض: '/images/properties/land.jpg',
        'محل تجاري': '/images/properties/shop.jpg',
        مكتب: '/images/properties/office.jpg',

        apartment: '/images/properties/apartment.jpg',
        villa: '/images/properties/villa.jpg',
        land: '/images/properties/land.jpg',
        shop: '/images/properties/shop.jpg',
        office: '/images/properties/office.jpg',
    };

    return (
        defaultImages[type] ??
        '/images/properties/default.jpg'
    );
}