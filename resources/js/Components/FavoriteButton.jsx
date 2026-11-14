import { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { Heart } from 'lucide-react';

export default function FavoriteButton({
    propertyId,
    initialFavorite = false,
    user = null,
}) {
    const [isFavorite, setIsFavorite] =
        useState(initialFavorite);

    useEffect(() => {
        if (user) {
            setIsFavorite(initialFavorite);
            return;
        }

        const saved = JSON.parse(
            localStorage.getItem(
                'guest_favorites'
            ) || '[]'
        );

        setIsFavorite(
            saved.includes(Number(propertyId))
        );
    }, [
        propertyId,
        user,
        initialFavorite,
    ]);

    function toggleGuestFavorite() {
        const saved = JSON.parse(
            localStorage.getItem(
                'guest_favorites'
            ) || '[]'
        );

        const id = Number(propertyId);

        let updated;

        if (saved.includes(id)) {
            updated = saved.filter(
                (item) => item !== id
            );

            setIsFavorite(false);
        } else {
            updated = [...saved, id];

            setIsFavorite(true);
        }

        localStorage.setItem(
            'guest_favorites',
            JSON.stringify(updated)
        );
    }

    function toggleFavorite() {
        /*
         * زائر بدون حساب
         */
        if (!user) {
            toggleGuestFavorite();
            return;
        }

        /*
         * المستخدم المسجل
         */
        if (isFavorite) {
            router.delete(
                `/user/react-favorites/${propertyId}`,
                {
                    preserveScroll: true,
                    onSuccess: () =>
                        setIsFavorite(false),
                }
            );

            return;
        }

        router.post(
            `/user/react-favorites/${propertyId}`,
            {},
            {
                preserveScroll: true,
                onSuccess: () =>
                    setIsFavorite(true),
            }
        );
    }

    return (
        <button
            type="button"
            onClick={toggleFavorite}
            className={`inline-flex items-center gap-2 rounded-xl px-4 py-2.5 font-semibold transition ${
                isFavorite
                    ? 'bg-red-50 text-red-600'
                    : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
            }`}
        >
            <Heart
                size={20}
                fill={
                    isFavorite
                        ? 'currentColor'
                        : 'none'
                }
            />

            {isFavorite
                ? 'محفوظ'
                : 'حفظ العقار'}
        </button>
    );
}