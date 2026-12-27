<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    Pencil,
    Plus,
    Trash2,
    UserCheck,
    UserPlus,
    Users,
    UserX,
    type LucideIcon,
} from '@lucide/vue';
import { computed, markRaw, ref } from 'vue';
import {
    destroy,
    store,
    update,
} from '@/actions/App/Http/Controllers/AdminUserController';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { dashboard } from '@/routes';

type DashboardStats = {
    totalUsers: number;
    verifiedUsers: number;
    unverifiedUsers: number;
    newUsersThisMonth: number;
};

type RecentUser = {
    id: number;
    name: string;
    email: string;
    verified: boolean;
    joinedAt: string | null;
};

type AdminUser = {
    id: number;
    name: string;
    email: string;
    createdAt: string | null;
};

type StatCard = {
    title: string;
    value: number;
    description: string;
    icon: LucideIcon;
};

const props = defineProps<{
    stats: DashboardStats;
    recentUsers: RecentUser[];
    adminUsers: AdminUser[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const statCards = computed<StatCard[]>(() => [
    {
        title: 'Total users',
        value: props.stats.totalUsers,
        description: 'Registered accounts',
        icon: markRaw(Users),
    },
    {
        title: 'Verified users',
        value: props.stats.verifiedUsers,
        description: 'Email address confirmed',
        icon: markRaw(UserCheck),
    },
    {
        title: 'Unverified users',
        value: props.stats.unverifiedUsers,
        description: 'Awaiting email verification',
        icon: markRaw(UserX),
    },
    {
        title: 'New this month',
        value: props.stats.newUsersThisMonth,
        description: 'Joined since the 1st',
        icon: markRaw(UserPlus),
    },
]);

const formDialogOpen = ref(false);
const editingAdmin = ref<AdminUser | null>(null);
const userForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const deleteDialogOpen = ref(false);
const deletingAdmin = ref<AdminUser | null>(null);
const deleteForm = useForm({});

function openCreateDialog(): void {
    editingAdmin.value = null;
    userForm.clearErrors();
    userForm.reset();
    formDialogOpen.value = true;
}

function openEditDialog(adminUser: AdminUser): void {
    editingAdmin.value = adminUser;
    userForm.clearErrors();
    userForm.name = adminUser.name;
    userForm.email = adminUser.email;
    userForm.password = '';
    userForm.password_confirmation = '';
    formDialogOpen.value = true;
}

function submitUserForm(): void {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            formDialogOpen.value = false;
            editingAdmin.value = null;
            userForm.reset();
        },
    };

    if (editingAdmin.value) {
        userForm.patch(update.url(editingAdmin.value.id), options);
    } else {
        userForm.post(store.url(), options);
    }
}

function openDeleteDialog(adminUser: AdminUser): void {
    deletingAdmin.value = adminUser;
    deleteForm.clearErrors();
    deleteDialogOpen.value = true;
}

function submitDelete(): void {
    if (!deletingAdmin.value) {
        return;
    }

    deleteForm.delete(destroy.url(deletingAdmin.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deleteDialogOpen.value = false;
            deletingAdmin.value = null;
        },
    });
}

function initials(name: string): string {
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
}

function formatDate(value: string | null): string {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('en', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date(value));
}
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4"
    >
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Welcome back, {{ user.name }}. Here is an overview of your
                application.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <Card
                v-for="stat in statCards"
                :key="stat.title"
                class="gap-4"
                :data-test="`stat-${stat.title.toLowerCase().replaceAll(' ', '-')}`"
            >
                <CardHeader
                    class="flex flex-row items-center justify-between gap-2"
                >
                    <CardTitle
                        class="text-sm font-medium text-muted-foreground"
                    >
                        {{ stat.title }}
                    </CardTitle>
                    <component
                        :is="stat.icon"
                        class="size-4 text-muted-foreground"
                    />
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-semibold tabular-nums">
                        {{ stat.value }}
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        {{ stat.description }}
                    </p>
                </CardContent>
            </Card>
        </div>

        <Card class="gap-4">
            <CardHeader
                class="flex flex-row flex-wrap items-start justify-between gap-4"
            >
                <div class="space-y-1.5">
                    <CardTitle>Admin users</CardTitle>
                    <CardDescription>
                        Manage the accounts that can sign in to the dashboard.
                    </CardDescription>
                </div>
                <Button
                    size="sm"
                    data-test="add-admin-button"
                    @click="openCreateDialog"
                >
                    <Plus class="size-4" />
                    Add admin
                </Button>
            </CardHeader>
            <CardContent>
                <div
                    v-if="adminUsers.length === 0"
                    class="py-8 text-center text-sm text-muted-foreground"
                >
                    No admin users yet.
                </div>
                <ul v-else class="divide-y">
                    <li
                        v-for="adminUser in adminUsers"
                        :key="adminUser.id"
                        class="flex flex-wrap items-center justify-between gap-4 py-3 first:pt-0 last:pb-0"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <Avatar>
                                <AvatarFallback class="text-xs font-medium">
                                    {{ initials(adminUser.name) }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="min-w-0">
                                <p
                                    class="flex items-center gap-2 truncate text-sm font-medium"
                                >
                                    {{ adminUser.name }}
                                    <Badge
                                        v-if="adminUser.id === user.id"
                                        variant="outline"
                                        class="text-[10px]"
                                    >
                                        You
                                    </Badge>
                                </p>
                                <p
                                    class="truncate text-xs text-muted-foreground"
                                >
                                    {{ adminUser.email }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="hidden text-xs text-muted-foreground sm:inline"
                            >
                                {{ formatDate(adminUser.createdAt) }}
                            </span>
                            <Button
                                variant="outline"
                                size="sm"
                                data-test="edit-admin-button"
                                @click="openEditDialog(adminUser)"
                            >
                                <Pencil class="size-3.5" />
                                Edit
                            </Button>
                            <Button
                                variant="ghost"
                                size="sm"
                                class="text-destructive hover:text-destructive"
                                :disabled="adminUser.id === user.id"
                                :title="
                                    adminUser.id === user.id
                                        ? 'You cannot delete your own account'
                                        : undefined
                                "
                                data-test="delete-admin-button"
                                @click="openDeleteDialog(adminUser)"
                            >
                                <Trash2 class="size-3.5" />
                                Delete
                            </Button>
                        </div>
                    </li>
                </ul>
            </CardContent>
        </Card>

        <Card class="gap-4">
            <CardHeader>
                <CardTitle>Recent users</CardTitle>
                <CardDescription>
                    The latest accounts to join your application.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <div
                    v-if="recentUsers.length === 0"
                    class="py-8 text-center text-sm text-muted-foreground"
                >
                    No users yet.
                </div>
                <ul v-else class="divide-y">
                    <li
                        v-for="recentUser in recentUsers"
                        :key="recentUser.id"
                        class="flex flex-wrap items-center justify-between gap-4 py-3 first:pt-0 last:pb-0"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <Avatar>
                                <AvatarFallback class="text-xs font-medium">
                                    {{ initials(recentUser.name) }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">
                                    {{ recentUser.name }}
                                </p>
                                <p
                                    class="truncate text-xs text-muted-foreground"
                                >
                                    {{ recentUser.email }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <Badge
                                :variant="
                                    recentUser.verified
                                        ? 'secondary'
                                        : 'outline'
                                "
                            >
                                {{
                                    recentUser.verified
                                        ? 'Verified'
                                        : 'Unverified'
                                }}
                            </Badge>
                            <span
                                class="hidden text-xs text-muted-foreground sm:inline"
                            >
                                {{ formatDate(recentUser.joinedAt) }}
                            </span>
                        </div>
                    </li>
                </ul>
            </CardContent>
        </Card>

        <Dialog
            :open="formDialogOpen"
            @update:open="formDialogOpen = $event"
        >
            <DialogContent class="sm:max-w-md">
                <form class="grid gap-4" @submit.prevent="submitUserForm">
                    <DialogHeader>
                        <DialogTitle>
                            {{ editingAdmin ? 'Edit admin user' : 'Add admin user' }}
                        </DialogTitle>
                        <DialogDescription>
                            {{
                                editingAdmin
                                    ? 'Update the account details or set a new password.'
                                    : 'Create a new account that can sign in and manage the dashboard.'
                            }}
                        </DialogDescription>
                    </DialogHeader>

                    <div class="grid gap-2">
                        <Label for="admin-name">Name</Label>
                        <Input
                            id="admin-name"
                            v-model="userForm.name"
                            required
                            autocomplete="name"
                            placeholder="Admin name"
                        />
                        <InputError :message="userForm.errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="admin-email">Email</Label>
                        <Input
                            id="admin-email"
                            v-model="userForm.email"
                            type="email"
                            required
                            autocomplete="email"
                            placeholder="admin@example.com"
                        />
                        <InputError :message="userForm.errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="admin-password">
                            {{
                                editingAdmin ? 'New password' : 'Password'
                            }}
                        </Label>
                        <PasswordInput
                            id="admin-password"
                            v-model="userForm.password"
                            :required="!editingAdmin"
                            autocomplete="new-password"
                            :placeholder="
                                editingAdmin
                                    ? 'Leave blank to keep current password'
                                    : 'Password'
                            "
                        />
                        <InputError :message="userForm.errors.password" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="admin-password-confirmation">
                            Confirm password
                        </Label>
                        <PasswordInput
                            id="admin-password-confirmation"
                            v-model="userForm.password_confirmation"
                            :required="!editingAdmin"
                            autocomplete="new-password"
                            placeholder="Repeat password"
                        />
                    </div>

                    <DialogFooter class="gap-2">
                        <Button
                            type="button"
                            variant="outline"
                            :disabled="userForm.processing"
                            @click="formDialogOpen = false"
                        >
                            Cancel
                        </Button>
                        <Button type="submit" :disabled="userForm.processing">
                            <Spinner v-if="userForm.processing" />
                            {{
                                editingAdmin ? 'Save changes' : 'Create admin'
                            }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <Dialog
            :open="deleteDialogOpen"
            @update:open="deleteDialogOpen = $event"
        >
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Delete admin user?</DialogTitle>
                    <DialogDescription>
                        This will permanently delete
                        <span class="font-medium text-foreground">
                            {{ deletingAdmin?.name }}
                        </span>
                        and revoke their access to the dashboard.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="deleteForm.processing"
                        @click="deleteDialogOpen = false"
                    >
                        Cancel
                    </Button>
                    <Button
                        type="button"
                        variant="destructive"
                        :disabled="deleteForm.processing"
                        data-test="confirm-delete-admin-button"
                        @click="submitDelete"
                    >
                        <Spinner v-if="deleteForm.processing" />
                        Delete admin
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
