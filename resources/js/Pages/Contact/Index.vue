<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3'

defineProps({
    contactEmail: {
        type: String,
        required: true,
    }
})

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
})

const subjects = [
    { label: 'General inquiry', value: 'general' },
    { label: 'Order inquiry', value: 'order' },
    { label: 'Shipping and delivery', value: 'shipping' },
    { label: 'Returns and refunds', value: 'returns' },
    { label: 'Product inquiry', value: 'product' },
    { label: 'Other', value: 'other' },
]

const handleSubmit = () => {
    form.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}
</script>
<template>
    <AppLayout title="Contact Us">

        <UContainer class="py-2 sm:py-4 lg:py-6">
            <div class="mx-auto max-w-2xl text-center">
                <UBadge label="Customer Support" color="primary" variant="subtle" class="mb-4" />

                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                    Contact us
                </h1>

                <p class="mt-4 text-muted">
                    Have a question about your order, our products,
                    or something else? We're here to help.
                </p>
            </div>

            <div class="mt-12 grid gap-8 lg:grid-cols-5 lg:gap-12">
                <!-- Contact information -->
                <div class="space-y-8 lg:col-span-2">
                    <div>
                        <h2 class="text-xl font-semibold">
                            Get in touch
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            Send us a message using the contact form
                            and our team will get back to you as soon
                            as possible.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-primary/10">
                                <UIcon name="i-lucide-mail" class="size-5 text-primary" />
                            </div>

                            <div>
                                <h3 class="font-medium">
                                    Email
                                </h3>

                                <p class="mt-1 text-sm text-muted">
                                    For general questions and support.
                                </p>

                                <a :href="`mailto:${contactEmail}`"
                                    class="mt-2 inline-block text-sm font-medium text-primary hover:underline">
                                    {{ contactEmail }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-primary/10">
                                <UIcon name="i-lucide-clock" class="size-5 text-primary" />
                            </div>

                            <div>
                                <h3 class="font-medium">
                                    Business hours
                                </h3>

                                <p class="mt-1 text-sm text-muted">
                                    Monday – Friday
                                </p>

                                <p class="mt-1 text-sm text-muted">
                                    9:00 AM – 5:00 PM
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-primary/10">
                                <UIcon name="i-lucide-package" class="size-5 text-primary" />
                            </div>

                            <div>
                                <h3 class="font-medium">
                                    Order support
                                </h3>

                                <p class="mt-1 text-sm leading-relaxed text-muted">
                                    Please include your order number
                                    when contacting us about an
                                    existing order.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact form -->
                <UCard class="lg:col-span-3">
                    <template #header>
                        <h2 class="text-xl font-semibold">
                            Send us a message
                        </h2>

                        <p class="mt-1 text-sm text-muted">
                            Fill out the form below to contact our team.
                        </p>
                    </template>

                    <form class="space-y-6" @submit.prevent="handleSubmit">
                        <div class="grid gap-6 sm:grid-cols-2">
                            <UFormField label="Full name" name="name" :error="form.errors.name" required>
                                <UInput v-model="form.name" placeholder="John Doe" autocomplete="name" size="lg"
                                    class="w-full" />
                            </UFormField>

                            <UFormField label="Email address" name="email" :error="form.errors.email" required>
                                <UInput v-model="form.email" type="email" placeholder="john@example.com"
                                    autocomplete="email" size="lg" class="w-full" />
                            </UFormField>
                        </div>

                        <UFormField label="Subject" name="subject" :error="form.errors.subject" required>
                            <USelect v-model="form.subject" :items="subjects" placeholder="Select a subject" size="lg"
                                class="w-full" />
                        </UFormField>

                        <UFormField label="Message" name="message" :error="form.errors.message" required>
                            <UTextarea v-model="form.message" placeholder="How can we help you?" :rows="6" :maxrows="6"
                                autoresize size="lg" class="w-full" />
                        </UFormField>

                        <UAlert v-if="form.recentlySuccessful" color="success" variant="subtle"
                            icon="i-lucide-circle-check" title="Message sent successfully"
                            description="Thank you for contacting us." />

                        <UButton type="submit" size="lg" trailing-icon="i-lucide-send" :loading="form.processing"
                            :disabled="form.processing" block>
                            Send message
                        </UButton>

                        <p class="text-center text-xs text-muted">
                            Your information will only be used to
                            respond to your inquiry.
                        </p>
                    </form>
                </UCard>
            </div>
        </UContainer>
    </AppLayout>
</template>