<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    Check,
    Clock,
    Fish,
    MapPin,
    Menu,
    MessageCircle,
    Phone,
    ShieldCheck,
    Snowflake,
    Sparkles,
    Truck,
    Wallet,
    X,
} from '@lucide/vue';
import { computed, markRaw, ref } from 'vue';
import SeafoodIcon from '@/components/SeafoodIcon.vue';
import { cn } from '@/lib/utils';
import { dashboard, login, logout } from '@/routes';

type Category = 'Semua' | 'Air Tawar' | 'Laut' | 'Seafood';
type SeafoodArt = 'fish' | 'shrimp' | 'squid' | 'crab';
type ProductBadge = 'Segar' | 'Favorit' | 'Premium' | 'Promo';

type Product = {
    id: number;
    name: string;
    category: Exclude<Category, 'Semua'>;
    description: string;
    price: number;
    unit: string;
    art: SeafoodArt;
    badge?: ProductBadge;
};

const shopName = 'Toko Ikan Segar';
const whatsappNumber = '6281234567890';
const whatsappDisplay = '+62 812-3456-7890';
const address = 'Jl. Nelayan No. 12, Pelabuhan Segar, Indonesia';
const openingHours = 'Setiap hari, 06.00 – 20.00 WIB';

const navLinks = [
    { href: '#beranda', label: 'Beranda' },
    { href: '#produk', label: 'Produk' },
    { href: '#keunggulan', label: 'Keunggulan' },
    { href: '#kontak', label: 'Kontak' },
];

const categories: Category[] = ['Semua', 'Air Tawar', 'Laut', 'Seafood'];

const products: Product[] = [
    {
        id: 1,
        name: 'Ikan Nila',
        category: 'Air Tawar',
        description:
            'Daging lembut dan manis, cocok untuk sup, bakar, atau goreng.',
        price: 35000,
        unit: 'kg',
        art: 'fish',
        badge: 'Segar',
    },
    {
        id: 2,
        name: 'Ikan Lele',
        category: 'Air Tawar',
        description: 'Lele segar pilihan, bersih dan tanpa bau lumpur.',
        price: 28000,
        unit: 'kg',
        art: 'fish',
    },
    {
        id: 3,
        name: 'Ikan Gurame',
        category: 'Air Tawar',
        description: 'Gurame ukuran sedang, favorit untuk resep keluarga.',
        price: 65000,
        unit: 'kg',
        art: 'fish',
        badge: 'Favorit',
    },
    {
        id: 4,
        name: 'Ikan Kakap Merah',
        category: 'Laut',
        description: 'Tangkapan segar harian langsung dari nelayan lokal.',
        price: 85000,
        unit: 'kg',
        art: 'fish',
        badge: 'Segar',
    },
    {
        id: 5,
        name: 'Ikan Tuna',
        category: 'Laut',
        description: 'Potongan tuna segar, cocok untuk steak atau sashimi.',
        price: 95000,
        unit: 'kg',
        art: 'fish',
    },
    {
        id: 6,
        name: 'Salmon Fillet',
        category: 'Laut',
        description: 'Fillet premium tanpa tulang, siap dimasak kapan saja.',
        price: 180000,
        unit: 'kg',
        art: 'fish',
        badge: 'Premium',
    },
    {
        id: 7,
        name: 'Udang Vaname',
        category: 'Seafood',
        description: 'Udang besar segar dengan tekstur kenyal dan manis.',
        price: 95000,
        unit: 'kg',
        art: 'shrimp',
        badge: 'Promo',
    },
    {
        id: 8,
        name: 'Cumi-cumi',
        category: 'Seafood',
        description: 'Cumi segar yang sudah dibersihkan, siap diolah.',
        price: 75000,
        unit: 'kg',
        art: 'squid',
    },
    {
        id: 9,
        name: 'Kepiting Bakau',
        category: 'Seafood',
        description: 'Kepiting bakau hidup dengan daging yang padat.',
        price: 120000,
        unit: 'kg',
        art: 'crab',
    },
];

const boardPickIds = [1, 4, 7, 6];

const categoryPanel: Record<Exclude<Category, 'Semua'>, string> = {
    'Air Tawar': 'bg-sea-mint',
    Laut: 'bg-sea-sky',
    Seafood: 'bg-sea-peach',
};

const badgeTone: Record<ProductBadge, string> = {
    Segar: 'bg-sea-mint text-sea-deep',
    Favorit: 'bg-sea-gold text-sea-deep',
    Premium: 'bg-sea-deep text-sea-cream',
    Promo: 'bg-sea-rust text-sea-cream',
};

const trustPoints = [
    '100% segar harian',
    'Harga per kg transparan',
    'Antar dingin ke rumah',
];

const marqueeItems = [
    'Ikan air tawar',
    'Ikan laut',
    'Seafood',
    'Segar tiap pagi',
    'Harga jujur',
    'Antar dingin',
];

const features = [
    {
        title: '100% Segar Setiap Hari',
        description:
            'Ikan dipilih setiap pagi langsung dari nelayan dan peternak terpercaya.',
        icon: markRaw(ShieldCheck),
    },
    {
        title: 'Rantai Dingin Terjaga',
        description:
            'Produk disimpan dan dikirim dengan es agar kualitas tetap prima sampai rumah.',
        icon: markRaw(Snowflake),
    },
    {
        title: 'Harga Transparan',
        description:
            'Harga jelas per kilogram tanpa biaya tersembunyi, cocok untuk keluarga maupun usaha.',
        icon: markRaw(Wallet),
    },
    {
        title: 'Antar Cepat & Terpercaya',
        description:
            'Pesanan diproses cepat dan dikirim ke alamatmu di area kota tanpa repot.',
        icon: markRaw(Truck),
    },
];

const orderSteps = [
    {
        title: 'Pilih & chat',
        description:
            'Klik Pesan pada produk yang kamu mau, lalu sebutkan jumlahnya.',
    },
    {
        title: 'Kami timbang',
        description:
            'Kami cek stok, timbang pesananmu, dan kabari total harganya.',
    },
    {
        title: 'Terima dingin',
        description:
            'Pesanan dikemas dengan es dan diantar sampai ke alamatmu.',
    },
];

const btnBase =
    'inline-flex items-center justify-center gap-2 rounded-full font-bold transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-rust';
const btnPrimary = cn(
    btnBase,
    'border-2 border-sea-deep bg-sea-rust text-sea-cream shadow-[3px_3px_0_0_var(--sea-shadow)] hover:-translate-y-0.5 hover:shadow-[5px_5px_0_0_var(--sea-shadow)] active:translate-y-px active:shadow-[2px_2px_0_0_var(--sea-shadow)]',
);
const btnInk = cn(
    btnBase,
    'border-2 border-sea-ink bg-sea-ink text-sea-paper shadow-[3px_3px_0_0_var(--sea-shadow)] hover:-translate-y-0.5 hover:shadow-[5px_5px_0_0_var(--sea-shadow)] active:translate-y-px active:shadow-[2px_2px_0_0_var(--sea-shadow)]',
);
const btnOutline = cn(
    btnBase,
    'border-2 border-sea-ink bg-transparent text-sea-ink hover:bg-sea-ink hover:text-sea-paper',
);
const btnGhost = cn(
    btnBase,
    'text-sea-muted hover:bg-sea-ink/10 hover:text-sea-ink',
);
const btnOnGold = cn(
    btnBase,
    'border-2 border-sea-deep bg-sea-deep text-sea-cream shadow-[3px_3px_0_0_rgba(18,51,46,0.25)] hover:-translate-y-0.5 hover:shadow-[5px_5px_0_0_rgba(18,51,46,0.25)] active:translate-y-px',
);

const page = usePage();
const user = computed(() => page.props.auth.user);

const activeCategory = ref<Category>('Semua');
const mobileMenuOpen = ref(false);

const filteredProducts = computed<Product[]>(() =>
    activeCategory.value === 'Semua'
        ? products
        : products.filter(
              (product) => product.category === activeCategory.value,
          ),
);

const boardPicks = computed(() =>
    boardPickIds.flatMap(
        (id) => products.find((product) => product.id === id) ?? [],
    ),
);

const rupiahFormatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

const todayLabel = new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
}).format(new Date());

function formatPrice(price: number): string {
    return rupiahFormatter.format(price);
}

function formatShortPrice(price: number): string {
    return `Rp${Math.round(price / 1000)}rb`;
}

function countFor(category: Category): number {
    return category === 'Semua'
        ? products.length
        : products.filter((product) => product.category === category).length;
}

function orderLink(product?: Product): string {
    const message = product
        ? `Halo ${shopName}, saya mau pesan ${product.name} (${formatPrice(product.price)}/${product.unit}). Apakah stok tersedia?`
        : `Halo ${shopName}, saya mau bertanya tentang produk ikan segar.`;

    return `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
}
</script>

<template>
    <Head title="Beranda">
        <meta
            name="description"
            content="Toko Ikan Segar — ikan air tawar, ikan laut, dan seafood segar pilihan setiap hari. Pesan mudah lewat WhatsApp dan diantar dingin sampai ke dapurmu."
        />
    </Head>

    <div
        class="flex min-h-screen flex-col bg-sea-paper font-sans text-sea-ink selection:bg-sea-gold selection:text-sea-deep"
        @keydown.escape.window="mobileMenuOpen = false"
    >
        <a
            href="#produk"
            class="sr-only z-50 rounded-full bg-sea-ink px-5 py-3 text-sm font-bold text-sea-paper focus:not-sr-only focus:fixed focus:top-3 focus:left-3"
        >
            Langsung ke produk
        </a>

        <div class="bg-sea-rust text-sea-cream">
            <div
                class="mx-auto flex h-9 w-full max-w-6xl items-center justify-between gap-4 px-4 text-[11px] font-semibold tracking-wide sm:px-6 sm:text-xs"
            >
                <p class="flex items-center gap-1.5">
                    <Snowflake class="size-3.5 shrink-0" aria-hidden="true" />
                    Ikan segar dipilih setiap pagi
                </p>
                <p class="hidden items-center gap-2 sm:flex">
                    <span
                        class="size-1.5 rounded-full bg-sea-gold"
                        aria-hidden="true"
                    ></span>
                    Gratis ongkir area kota &middot; Buka 06.00–20.00 WIB
                </p>
            </div>
        </div>

        <header
            class="sticky top-0 z-40 border-b-2 border-sea-ink/10 bg-sea-paper/90 backdrop-blur-md"
        >
            <div
                class="mx-auto flex h-[4.5rem] w-full max-w-6xl items-center justify-between gap-2 px-3 sm:gap-3 sm:px-6"
            >
                <Link
                    href="/"
                    class="group flex shrink-0 items-center gap-2 rounded-full focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sea-rust sm:gap-3"
                    aria-label="Toko Ikan Segar — kembali ke beranda"
                >
                    <span
                        class="flex size-9 items-center justify-center rounded-xl border-2 border-sea-deep bg-sea-rust text-sea-cream shadow-[2px_2px_0_0_var(--sea-shadow)] transition-transform duration-200 group-hover:-rotate-6 sm:size-10"
                    >
                        <Fish class="size-5" aria-hidden="true" />
                    </span>
                    <span class="leading-tight">
                        <span
                            class="block font-display text-base leading-none font-black tracking-tight text-sea-ink sm:text-lg"
                            >{{ shopName }}</span
                        >
                        <span
                            class="mt-1 block text-[10px] font-semibold tracking-[0.18em] text-sea-muted uppercase"
                            >Segar dari nelayan</span
                        >
                    </span>
                </Link>

                <nav
                    class="hidden items-center gap-6 text-sm font-semibold text-sea-muted lg:flex xl:gap-7"
                    aria-label="Navigasi utama"
                >
                    <a
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="relative py-1 transition-colors after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:origin-left after:scale-x-0 after:bg-sea-rust after:transition-transform hover:text-sea-ink hover:after:scale-x-100"
                        >{{ link.label }}</a
                    >
                </nav>

                <div class="flex items-center gap-2">
                    <template v-if="user">
                        <Link
                            :href="dashboard()"
                            :class="
                                cn(
                                    btnOutline,
                                    'hidden px-4 py-2 text-xs lg:inline-flex',
                                )
                            "
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="logout()"
                            method="post"
                            as="button"
                            :class="
                                cn(
                                    btnGhost,
                                    'hidden px-3 py-2 text-xs lg:inline-flex',
                                )
                            "
                        >
                            Keluar
                        </Link>
                    </template>
                    <Link
                        v-else
                        :href="login()"
                        :class="
                            cn(
                                btnGhost,
                                'hidden px-3.5 py-2 text-sm lg:inline-flex',
                            )
                        "
                    >
                        Masuk
                    </Link>
                    <a
                        :href="orderLink()"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Pesan sekarang via WhatsApp"
                        :class="
                            cn(
                                btnPrimary,
                                'size-10 px-0 sm:size-auto sm:px-5 sm:py-2.5 sm:text-sm',
                            )
                        "
                    >
                        <MessageCircle class="size-4" aria-hidden="true" />
                        <span class="hidden sm:inline">Pesan Sekarang</span>
                    </a>
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-full border-2 border-sea-ink/15 text-sea-ink transition-colors hover:bg-sea-ink/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-rust lg:hidden"
                        :aria-expanded="mobileMenuOpen"
                        aria-controls="mobile-menu"
                        :aria-label="
                            mobileMenuOpen ? 'Tutup menu' : 'Buka menu'
                        "
                        @click="mobileMenuOpen = !mobileMenuOpen"
                    >
                        <X
                            v-if="mobileMenuOpen"
                            class="size-5"
                            aria-hidden="true"
                        />
                        <Menu v-else class="size-5" aria-hidden="true" />
                    </button>
                </div>
            </div>

            <div
                v-if="mobileMenuOpen"
                id="mobile-menu"
                class="border-t-2 border-sea-ink/10 bg-sea-paper px-4 pt-3 pb-5 lg:hidden"
            >
                <nav class="flex flex-col" aria-label="Navigasi mobile">
                    <a
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="flex items-center justify-between rounded-xl px-2 py-3 text-base font-semibold text-sea-ink transition-colors hover:bg-sea-ink/10"
                        @click="mobileMenuOpen = false"
                    >
                        {{ link.label }}
                        <ArrowRight
                            class="size-4 text-sea-muted"
                            aria-hidden="true"
                        />
                    </a>
                </nav>
                <div
                    class="mt-3 flex items-center gap-2 border-t-2 border-sea-ink/10 pt-4"
                >
                    <template v-if="user">
                        <Link
                            :href="dashboard()"
                            :class="
                                cn(btnOutline, 'flex-1 px-4 py-2.5 text-sm')
                            "
                            @click="mobileMenuOpen = false"
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="logout()"
                            method="post"
                            as="button"
                            :class="cn(btnGhost, 'px-4 py-2.5 text-sm')"
                        >
                            Keluar
                        </Link>
                    </template>
                    <Link
                        v-else
                        :href="login()"
                        :class="cn(btnOutline, 'flex-1 px-4 py-2.5 text-sm')"
                        @click="mobileMenuOpen = false"
                    >
                        Masuk
                    </Link>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <section id="beranda" class="relative overflow-hidden">
                <div
                    class="pointer-events-none absolute inset-0"
                    aria-hidden="true"
                >
                    <div
                        class="absolute -top-32 right-[-10%] size-[30rem] rounded-full bg-sea-mint/60 blur-3xl dark:bg-sea-mint/10"
                    ></div>
                    <div
                        class="absolute bottom-[-30%] left-[-15%] size-[26rem] rounded-full bg-sea-gold/30 blur-3xl dark:bg-sea-gold/10"
                    ></div>
                </div>

                <div
                    class="relative mx-auto grid w-full max-w-6xl items-center gap-14 px-4 pt-12 pb-16 sm:px-6 sm:pt-16 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12 lg:pt-20 lg:pb-24"
                >
                    <div class="flex flex-col items-start">
                        <p
                            class="flex items-center gap-2 text-[11px] font-bold tracking-[0.22em] text-sea-rust uppercase dark:text-sea-coral"
                        >
                            <span
                                class="size-2 rounded-full bg-sea-rust"
                                aria-hidden="true"
                            ></span>
                            Pasar ikan segar &middot; Pelabuhan Segar
                        </p>
                        <h1
                            class="mt-5 font-display text-[clamp(2.3rem,11vw,2.65rem)] leading-[0.92] font-black tracking-[-0.03em] text-sea-ink sm:text-6xl lg:text-[clamp(3.6rem,5vw,4.6rem)]"
                        >
                            Segar dari laut,
                            <span
                                class="block text-[0.9em] text-sea-rust italic dark:text-sea-coral"
                                >sampai ke dapur.</span
                            >
                        </h1>
                        <p
                            class="mt-6 max-w-xl text-base leading-relaxed text-sea-muted sm:text-lg"
                        >
                            Pilih ikan air tawar, ikan laut, dan seafood
                            favoritmu dengan kualitas terbaik. Dikirim dingin
                            setiap hari sampai ke dapurmu.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a
                                href="#produk"
                                :class="
                                    cn(btnInk, 'px-6 py-3 text-sm sm:text-base')
                                "
                            >
                                Lihat lapak hari ini
                                <ArrowRight class="size-4" aria-hidden="true" />
                            </a>
                            <a
                                :href="orderLink()"
                                target="_blank"
                                rel="noopener noreferrer"
                                :class="
                                    cn(
                                        btnOutline,
                                        'px-6 py-3 text-sm sm:text-base',
                                    )
                                "
                            >
                                <MessageCircle
                                    class="size-4"
                                    aria-hidden="true"
                                />
                                Pesan via WhatsApp
                            </a>
                        </div>

                        <ul
                            class="mt-8 flex flex-wrap gap-x-6 gap-y-2.5 border-t-2 border-dashed border-sea-ink/10 pt-6 text-sm font-medium text-sea-muted"
                        >
                            <li
                                v-for="point in trustPoints"
                                :key="point"
                                class="flex items-center gap-2"
                            >
                                <span
                                    class="flex size-4 shrink-0 items-center justify-center rounded-full bg-sea-rust text-sea-cream"
                                    aria-hidden="true"
                                >
                                    <Check class="size-2.5" :stroke-width="3" />
                                </span>
                                {{ point }}
                            </li>
                        </ul>
                    </div>

                    <div
                        class="relative mx-auto w-full max-w-md lg:max-w-[30rem]"
                    >
                        <div
                            class="relative overflow-hidden rounded-[1.75rem] border-2 border-sea-deep bg-sea-deep p-6 text-sea-cream shadow-[8px_8px_0_0_var(--sea-shadow)] sm:p-8 lg:-rotate-[1.2deg]"
                        >
                            <Fish
                                class="pointer-events-none absolute -right-6 -bottom-8 size-48 rotate-[-14deg] text-sea-cream/[0.06]"
                                aria-hidden="true"
                            />
                            <div
                                class="relative flex items-start justify-between gap-4"
                            >
                                <div>
                                    <p
                                        class="flex items-center gap-2 text-[10px] font-bold tracking-[0.25em] text-sea-gold uppercase"
                                    >
                                        <span
                                            class="size-1.5 rounded-full bg-sea-gold motion-safe:animate-pulse"
                                            aria-hidden="true"
                                        ></span>
                                        Papan harga &middot; stok pagi
                                    </p>
                                    <p
                                        class="mt-1.5 font-display text-2xl leading-none font-bold"
                                    >
                                        {{ todayLabel }}
                                    </p>
                                </div>
                            </div>

                            <ul class="relative mt-6 space-y-4">
                                <li
                                    v-for="item in boardPicks"
                                    :key="item.id"
                                    class="flex items-baseline gap-3"
                                >
                                    <span class="font-medium text-sea-cream">{{
                                        item.name
                                    }}</span>
                                    <span
                                        class="min-h-px flex-1 border-b border-dashed border-sea-cream/25"
                                        aria-hidden="true"
                                    ></span>
                                    <span
                                        class="font-display text-lg leading-none font-bold text-sea-gold"
                                        >{{
                                            formatShortPrice(item.price)
                                        }}</span
                                    >
                                </li>
                            </ul>

                            <div
                                class="relative mt-7 flex items-center justify-between gap-3 border-t border-sea-cream/15 pt-4 text-xs text-sea-cream/70"
                            >
                                <span
                                    >Harga per kg &middot; ikut harga
                                    pasar</span
                                >
                                <a
                                    href="#produk"
                                    class="inline-flex shrink-0 items-center gap-1 font-bold text-sea-cream underline decoration-sea-gold decoration-2 underline-offset-4 transition-colors hover:text-sea-gold"
                                >
                                    Semua produk
                                </a>
                            </div>
                        </div>

                        <div
                            class="absolute -top-5 right-1 flex size-20 rotate-6 flex-col items-center justify-center gap-0.5 rounded-full border-2 border-sea-deep bg-sea-gold text-center text-sea-deep shadow-[3px_3px_0_0_var(--sea-shadow)] sm:-right-4 sm:size-24"
                            aria-hidden="true"
                        >
                            <Sparkles class="size-4" />
                            <span
                                class="font-display text-[11px] leading-[1.05] font-black uppercase sm:text-xs"
                                >Segar<br />tiap pagi</span
                            >
                        </div>
                    </div>
                </div>
            </section>

            <div
                class="overflow-hidden border-y-2 border-sea-deep bg-sea-cream py-3 text-sea-deep select-none sm:py-3.5"
                aria-hidden="true"
            >
                <div class="store-marquee flex w-max">
                    <div
                        v-for="copy in 2"
                        :key="copy"
                        class="flex shrink-0 items-center gap-7 pr-7 sm:gap-8 sm:pr-8"
                    >
                        <template
                            v-for="item in marqueeItems"
                            :key="`${copy}-${item}`"
                        >
                            <span
                                class="font-display text-sm font-black tracking-[0.16em] whitespace-nowrap uppercase sm:text-base"
                                >{{ item }}</span
                            >
                            <Fish
                                class="size-4 shrink-0 text-sea-rust sm:size-5"
                            />
                        </template>
                    </div>
                </div>
            </div>

            <section
                id="produk"
                class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:py-24"
            >
                <div
                    class="flex flex-col gap-7 md:flex-row md:items-end md:justify-between"
                >
                    <div class="max-w-xl">
                        <p
                            class="text-[11px] font-bold tracking-[0.22em] text-sea-rust uppercase dark:text-sea-coral"
                        >
                            Lapak hari ini
                        </p>
                        <h2
                            class="mt-3 font-display text-4xl leading-[0.95] font-black tracking-tight text-sea-ink sm:text-5xl"
                        >
                            Pilih tangkapan segarmu.
                        </h2>
                        <p class="mt-4 leading-relaxed text-sea-muted">
                            Harga per kilogram mengikuti harga pasar pagi ini.
                            Tekan &ldquo;Pesan&rdquo; untuk langsung chat lewat
                            WhatsApp.
                        </p>
                    </div>

                    <div
                        class="flex flex-wrap gap-2"
                        role="group"
                        aria-label="Filter kategori produk"
                    >
                        <button
                            v-for="category in categories"
                            :key="category"
                            type="button"
                            :aria-pressed="activeCategory === category"
                            :class="
                                cn(
                                    'inline-flex items-center gap-2 rounded-full border-2 px-4 py-2 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-rust',
                                    activeCategory === category
                                        ? 'border-sea-ink bg-sea-ink text-sea-paper'
                                        : 'border-sea-ink/15 text-sea-muted hover:border-sea-ink/40 hover:text-sea-ink',
                                )
                            "
                            @click="activeCategory = category"
                        >
                            {{ category }}
                            <span
                                :class="
                                    cn(
                                        'rounded-full px-1.5 py-0.5 text-[10px] leading-none font-black',
                                        activeCategory === category
                                            ? 'bg-sea-paper/20 text-sea-paper'
                                            : 'bg-sea-ink/10 text-sea-muted',
                                    )
                                "
                                >{{ countFor(category) }}</span
                            >
                        </button>
                    </div>
                </div>

                <div
                    :key="activeCategory"
                    class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="(product, index) in filteredProducts"
                        :key="product.id"
                        class="store-card-in group relative flex flex-col overflow-hidden rounded-[1.5rem] border-2 border-sea-ink/10 bg-sea-surface text-sea-ink shadow-[4px_4px_0_0_var(--sea-shadow)] transition-[transform,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-[7px_7px_0_0_var(--sea-shadow)]"
                        :style="{ animationDelay: `${index * 45}ms` }"
                    >
                        <div
                            :class="
                                cn(
                                    'relative flex h-44 items-center justify-center overflow-hidden border-b-2 border-sea-deep/10',
                                    categoryPanel[product.category],
                                )
                            "
                        >
                            <div
                                class="store-dots pointer-events-none absolute inset-0 text-sea-deep/10"
                                aria-hidden="true"
                            ></div>
                            <div
                                class="relative flex size-28 items-center justify-center rounded-full border-2 border-sea-deep/80 bg-sea-cream/75 text-sea-deep shadow-[3px_3px_0_0_rgba(18,51,46,0.15)] transition-transform duration-300 group-hover:scale-105 group-hover:-rotate-6"
                            >
                                <span
                                    class="absolute inset-[7px] rounded-full border border-dashed border-sea-deep/30"
                                    aria-hidden="true"
                                ></span>
                                <SeafoodIcon
                                    :kind="product.art"
                                    class="size-16"
                                />
                            </div>
                            <span
                                v-if="product.badge"
                                :class="
                                    cn(
                                        'absolute top-4 left-4 rounded-full border-2 border-sea-deep px-3 py-1 text-[10px] font-black tracking-[0.12em] uppercase shadow-[2px_2px_0_0_var(--sea-shadow)]',
                                        badgeTone[product.badge],
                                    )
                                "
                            >
                                {{ product.badge }}
                            </span>
                            <span
                                class="absolute right-4 bottom-3 text-[10px] font-bold tracking-[0.18em] text-sea-deep/70 uppercase"
                                >{{ product.category }}</span
                            >
                        </div>

                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <h3
                                class="font-display text-[1.65rem] leading-tight font-bold tracking-tight text-sea-ink"
                            >
                                {{ product.name }}
                            </h3>
                            <p
                                class="mt-2 flex-1 text-sm leading-relaxed text-sea-muted"
                            >
                                {{ product.description }}
                            </p>
                            <div
                                class="mt-5 flex items-center justify-between gap-3 border-t-2 border-dashed border-sea-ink/15 pt-4"
                            >
                                <p class="flex items-baseline gap-1">
                                    <span
                                        class="font-display text-2xl font-black tracking-tight text-sea-ink"
                                        >{{ formatPrice(product.price) }}</span
                                    >
                                    <span
                                        class="text-xs font-semibold text-sea-muted"
                                        >/{{ product.unit }}</span
                                    >
                                </p>
                                <a
                                    :href="orderLink(product)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :class="cn(btnPrimary, 'px-4 py-2 text-xs')"
                                    :aria-label="`Pesan ${product.name} lewat WhatsApp`"
                                >
                                    Pesan
                                    <ArrowUpRight
                                        class="size-3.5"
                                        aria-hidden="true"
                                    />
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <section
                id="keunggulan"
                class="relative overflow-hidden border-y-2 border-sea-deep bg-sea-deep text-sea-cream"
            >
                <Fish
                    class="pointer-events-none absolute -right-12 -bottom-14 size-64 rotate-[-12deg] text-sea-cream/[0.035]"
                    aria-hidden="true"
                />
                <div
                    class="relative mx-auto grid w-full max-w-6xl gap-10 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16"
                >
                    <div>
                        <p
                            class="text-[11px] font-bold tracking-[0.22em] text-sea-gold uppercase"
                        >
                            Kenapa kami?
                        </p>
                        <h2
                            class="mt-3 font-display text-4xl leading-[0.95] font-black tracking-tight sm:text-5xl"
                        >
                            Dari laut ke dapur,
                            <span class="text-sea-gold italic"
                                >tanpa drama.</span
                            >
                        </h2>
                        <p
                            class="mt-5 max-w-md text-base leading-relaxed text-sea-cream/75"
                        >
                            Kami menjaga kesegaran dan kualitas di setiap
                            langkah, dari laut sampai ke meja makanmu.
                        </p>
                    </div>

                    <ul
                        class="divide-y divide-sea-cream/15 border-y border-sea-cream/15"
                    >
                        <li
                            v-for="(feature, index) in features"
                            :key="feature.title"
                            class="flex items-start gap-4 py-6 sm:gap-5"
                        >
                            <span
                                class="flex size-11 shrink-0 items-center justify-center rounded-xl border border-sea-cream/15 bg-sea-cream/5 text-sea-gold"
                                aria-hidden="true"
                            >
                                <component :is="feature.icon" class="size-5" />
                            </span>
                            <div class="flex-1">
                                <h3 class="font-display text-xl font-bold">
                                    {{ feature.title }}
                                </h3>
                                <p
                                    class="mt-1.5 text-sm leading-relaxed text-sea-cream/70"
                                >
                                    {{ feature.description }}
                                </p>
                            </div>
                            <span
                                class="hidden font-display text-sm font-black text-sea-cream/25 sm:block"
                                aria-hidden="true"
                                >0{{ index + 1 }}</span
                            >
                        </li>
                    </ul>
                </div>
            </section>

            <section
                class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:py-24"
            >
                <div
                    class="relative overflow-hidden rounded-[2rem] border-2 border-sea-deep bg-sea-gold p-7 text-sea-deep shadow-[6px_6px_0_0_var(--sea-shadow)] sm:p-10 lg:p-12"
                >
                    <div
                        class="store-dots pointer-events-none absolute inset-0 text-sea-deep/10"
                        aria-hidden="true"
                    ></div>

                    <div
                        class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between"
                    >
                        <div class="max-w-xl">
                            <p
                                class="inline-flex items-center rounded-full bg-sea-deep px-3 py-1 text-[10px] font-bold tracking-[0.2em] text-sea-gold uppercase"
                            >
                                Cara pesan
                            </p>
                            <h2
                                class="mt-3 font-display text-4xl leading-[0.95] font-black tracking-tight sm:text-5xl"
                            >
                                Siap masak ikan segar
                                <span class="italic">hari ini?</span>
                            </h2>
                            <p
                                class="mt-4 text-sm leading-relaxed font-medium text-sea-deep-soft sm:text-base"
                            >
                                Pesan langsung lewat WhatsApp. Tim kami bantu
                                pilih ikan, timbang, dan konfirmasi total harga
                                sebelum dikirim.
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-col items-start gap-2.5">
                            <a
                                :href="orderLink()"
                                target="_blank"
                                rel="noopener noreferrer"
                                :class="
                                    cn(
                                        btnOnGold,
                                        'w-full px-6 py-3.5 text-sm sm:w-auto',
                                    )
                                "
                            >
                                <MessageCircle
                                    class="size-4"
                                    aria-hidden="true"
                                />
                                Pesan via WhatsApp
                                <ArrowUpRight
                                    class="size-4"
                                    aria-hidden="true"
                                />
                            </a>
                            <span
                                class="text-xs font-semibold text-sea-deep-soft"
                                >Dibalas cepat &middot; Setiap hari 06.00–20.00
                                WIB</span
                            >
                        </div>
                    </div>

                    <ol
                        class="relative mt-10 grid gap-6 border-t-2 border-sea-deep/15 pt-8 sm:grid-cols-3 sm:gap-8"
                    >
                        <li
                            v-for="(step, index) in orderSteps"
                            :key="step.title"
                            class="flex gap-4"
                        >
                            <span
                                class="font-display text-2xl leading-none font-black text-sea-deep"
                                aria-hidden="true"
                                >0{{ index + 1 }}</span
                            >
                            <div>
                                <h3 class="font-display text-lg font-bold">
                                    {{ step.title }}
                                </h3>
                                <p
                                    class="mt-1 text-sm leading-relaxed text-sea-deep-soft"
                                >
                                    {{ step.description }}
                                </p>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>
        </main>

        <footer
            id="kontak"
            class="relative overflow-hidden bg-sea-deep text-sea-cream"
        >
            <div
                class="mx-auto grid w-full max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr] lg:gap-16"
            >
                <div>
                    <Link
                        href="/"
                        class="inline-flex items-center gap-3 rounded-full focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sea-gold"
                    >
                        <span
                            class="flex size-10 items-center justify-center rounded-xl border-2 border-sea-cream/20 bg-sea-rust text-sea-cream"
                        >
                            <Fish class="size-5" aria-hidden="true" />
                        </span>
                        <span
                            class="font-display text-xl font-black tracking-tight"
                            >{{ shopName }}</span
                        >
                    </Link>
                    <p
                        class="mt-4 max-w-xs text-sm leading-relaxed text-sea-cream/70"
                    >
                        Menyediakan ikan air tawar, ikan laut, dan seafood segar
                        setiap hari untuk keluarga dan pelaku usaha.
                    </p>
                    <p
                        class="mt-5 inline-flex items-center gap-2 rounded-full border border-sea-gold/40 bg-sea-gold/10 px-3.5 py-1.5 text-[11px] font-bold tracking-wider text-sea-gold uppercase"
                    >
                        <Sparkles class="size-3.5" aria-hidden="true" />
                        Segar tiap pagi
                    </p>
                </div>

                <div>
                    <h2
                        class="text-[11px] font-bold tracking-[0.2em] text-sea-gold uppercase"
                    >
                        Kontak
                    </h2>
                    <ul class="mt-4 space-y-3 text-sm text-sea-cream/75">
                        <li class="flex items-start gap-2.5">
                            <Phone
                                class="mt-0.5 size-4 shrink-0 text-sea-gold"
                                aria-hidden="true"
                            />
                            <a
                                :href="`https://wa.me/${whatsappNumber}`"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-medium transition-colors hover:text-sea-gold"
                                >{{ whatsappDisplay }}</a
                            >
                        </li>
                        <li class="flex items-start gap-2.5">
                            <MapPin
                                class="mt-0.5 size-4 shrink-0 text-sea-gold"
                                aria-hidden="true"
                            />
                            <span>{{ address }}</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2
                        class="text-[11px] font-bold tracking-[0.2em] text-sea-gold uppercase"
                    >
                        Jam operasional
                    </h2>
                    <ul class="mt-4 space-y-3 text-sm text-sea-cream/75">
                        <li class="flex items-start gap-2.5">
                            <Clock
                                class="mt-0.5 size-4 shrink-0 text-sea-gold"
                                aria-hidden="true"
                            />
                            <span>{{ openingHours }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <MessageCircle
                                class="mt-0.5 size-4 shrink-0 text-sea-gold"
                                aria-hidden="true"
                            />
                            <span
                                >Pesanan via WhatsApp dilayani setiap
                                hari.</span
                            >
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-sea-cream/15">
                <div
                    class="mx-auto flex w-full max-w-6xl flex-col items-start justify-between gap-2 px-4 py-6 text-xs text-sea-cream/65 sm:flex-row sm:items-center sm:px-6"
                >
                    <p>
                        &copy; {{ new Date().getFullYear() }} {{ shopName }}.
                        Semua hak dilindungi.
                    </p>
                    <p class="font-display text-sm text-sea-cream/80 italic">
                        Ikan segar, harga jujur, pelanggan senang.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.store-dots {
    background-image: radial-gradient(currentColor 1.2px, transparent 1.2px);
    background-size: 14px 14px;
}

.store-marquee {
    animation: store-marquee 34s linear infinite;
}

.store-marquee:hover {
    animation-play-state: paused;
}

@keyframes store-marquee {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}

.store-card-in {
    animation: store-card-in 0.45s cubic-bezier(0.2, 0.7, 0.3, 1) backwards;
}

@keyframes store-card-in {
    from {
        opacity: 0;
        transform: translateY(14px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .store-marquee {
        animation: none;
    }

    .store-card-in {
        animation: none;
    }
}
</style>
