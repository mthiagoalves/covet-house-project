<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, onUnmounted, ref, watch } from 'vue';

const props = defineProps<{ open: boolean; context: string; contextType?: 'Catalogue' | 'Inquiry' }>();
const emit = defineEmits<{ close: []; submitted: [] }>();

const profile = ref<'Professional' | 'Private Client'>('Professional');
const submitted = ref(false);
const countries = [
    'Brazil', 'United States', 'Portugal', 'United Kingdom', 'France', 'United Arab Emirates',
    'Germany', 'Italy', 'Spain', 'Canada', 'Australia', 'Other',
];
const industries = [
    'Architect', 'Interior Designer', 'Furniture Store', 'Hotel', 'Distributor', 'Agent',
    'Freelancer', 'Press', 'Final Buyer', 'Other',
];

const form = useForm({
    formType: 'Article Inquiry',
    first_name: '',
    last_name: '',
    email: '',
    country: '',
    phone: '',
    privacy_policy: false,
    industry: '',
    profile_type: profile.value,
    state: '',
    request_context: props.context,
    catalogue_id: '',
    catalogue_title: '',
});

const modalTitle = computed(() => `${props.contextType === 'Catalogue' ? 'Download' : 'Request'} — ${props.context}`);

watch(() => props.open, (isOpen) => {
    submitted.value = false;
    if (isOpen) {
        form.clearErrors();
        document.addEventListener('keydown', handleKeydown);
    } else {
        document.removeEventListener('keydown', handleKeydown);
    }
});

watch(profile, (value) => { form.profile_type = value; });
watch(() => props.context, (value) => { form.request_context = value; });

function handleKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') emit('close');
}

function submit(): void {
    const [firstName = '', ...rest] = form.first_name.trim().split(/\s+/);
    form.last_name = rest.join(' ') || firstName;
    form.formType = props.contextType === 'Catalogue' ? 'Catalogue' : 'Article Inquiry';
    if (props.contextType === 'Catalogue') {
        form.catalogue_id = props.context.toLowerCase().replace(/[^a-z0-9]+/g, '-');
        form.catalogue_title = props.context;
    }

    form.post('/downloads/general-download', {
        preserveScroll: true,
        onSuccess: () => {
            submitted.value = true;
            emit('submitted');
        },
    });
}

onUnmounted(() => document.removeEventListener('keydown', handleKeydown));
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/70 p-4" @click.self="emit('close')">
            <section role="dialog" aria-modal="true" :aria-label="modalTitle" class="relative my-auto w-full max-w-2xl bg-white px-6 py-8 text-neutral-900 shadow-2xl md:px-10 md:py-10">
                <button type="button" class="absolute right-4 top-3 p-2 text-2xl leading-none text-neutral-500 hover:text-black" aria-label="Close form" @click="emit('close')">×</button>
                <template v-if="!submitted">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-[#9e7e43]">Covet House</p>
                    <h2 class="mt-2 pr-8 font-serif text-2xl md:text-3xl">{{ modalTitle }}</h2>
                    <div class="mt-6 grid grid-cols-2 border border-neutral-300 text-[10px] font-semibold uppercase tracking-[0.15em]">
                        <button v-for="option in ['Professional', 'Private Client'] as const" :key="option" type="button" class="px-3 py-3 transition" :class="profile === option ? 'bg-neutral-900 text-white' : 'bg-white text-neutral-700'" @click="profile = option">{{ option }}</button>
                    </div>

                    <form class="mt-6 grid gap-4 md:grid-cols-2" @submit.prevent="submit">
                        <label class="grid gap-1 text-xs uppercase tracking-wide md:col-span-2">Name
                            <input v-model="form.first_name" required autocomplete="name" class="border border-neutral-300 px-3 py-3 text-sm normal-case tracking-normal outline-none focus:border-[#9e7e43]" />
                            <span v-if="form.errors.first_name || form.errors.last_name" class="text-xs text-red-700">{{ form.errors.first_name || form.errors.last_name }}</span>
                        </label>
                        <label class="grid gap-1 text-xs uppercase tracking-wide">Email
                            <input v-model="form.email" type="email" required autocomplete="email" class="border border-neutral-300 px-3 py-3 text-sm normal-case tracking-normal outline-none focus:border-[#9e7e43]" />
                            <span v-if="form.errors.email" class="text-xs text-red-700">{{ form.errors.email }}</span>
                        </label>
                        <label class="grid gap-1 text-xs uppercase tracking-wide">Country
                            <select v-model="form.country" required autocomplete="country-name" class="border border-neutral-300 bg-white px-3 py-3 text-sm normal-case tracking-normal outline-none focus:border-[#9e7e43]">
                                <option value="" disabled>Select country</option>
                                <option v-for="country in countries" :key="country">{{ country }}</option>
                            </select>
                            <span v-if="form.errors.country" class="text-xs text-red-700">{{ form.errors.country }}</span>
                        </label>
                        <label v-if="form.country === 'United States'" class="grid gap-1 text-xs uppercase tracking-wide md:col-span-2">State (USA only)
                            <input v-model="form.state" autocomplete="address-level1" class="border border-neutral-300 px-3 py-3 text-sm normal-case tracking-normal outline-none focus:border-[#9e7e43]" />
                        </label>
                        <label class="grid gap-1 text-xs uppercase tracking-wide md:col-span-2">Industry
                            <select v-model="form.industry" required class="border border-neutral-300 bg-white px-3 py-3 text-sm normal-case tracking-normal outline-none focus:border-[#9e7e43]">
                                <option value="" disabled>Select industry</option>
                                <option v-for="industry in industries" :key="industry">{{ industry }}</option>
                            </select>
                        </label>
                        <label class="flex items-start gap-3 text-xs leading-relaxed text-neutral-600 md:col-span-2">
                            <input v-model="form.privacy_policy" type="checkbox" required class="mt-1 accent-neutral-900" />
                            <span>I have read and accept the <Link href="/privacy-policy" class="underline underline-offset-2">Covet House Privacy Policy</Link>.</span>
                        </label>
                        <p v-if="form.errors.privacy_policy" class="text-xs text-red-700 md:col-span-2">Please accept the Privacy Policy to continue.</p>
                        <button type="submit" :disabled="form.processing" class="bg-neutral-900 px-6 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-white transition hover:bg-[#9e7e43] disabled:opacity-60 md:col-span-2">
                            {{ form.processing ? 'Sending…' : props.contextType === 'Catalogue' ? 'Download Now' : 'Send Request' }}
                        </button>
                    </form>
                </template>
                <div v-else class="py-10 text-center" role="status">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-[#9e7e43]">Covet House</p>
                    <h2 class="mt-4 font-serif text-3xl">Thank you for your request</h2>
                    <p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-neutral-600">Your request has been successfully submitted. You will receive the requested information at the email address provided.</p>
                    <button type="button" class="mt-8 border border-neutral-900 px-6 py-3 text-[10px] font-semibold uppercase tracking-[0.2em] hover:bg-neutral-900 hover:text-white" @click="emit('close')">Close</button>
                </div>
            </section>
        </div>
    </Teleport>
</template>
