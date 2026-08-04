import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import LeadForm from "@/Components/LeadForm";

export default function Create({ auth, statuses, defaultStatus }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            <Head title="Create Lead" />

            <div className="p-6">
                <h1 className="text-2xl font-bold mb-6">
                    Create Lead
                </h1>

                <LeadForm statuses={statuses} defaultStatus={defaultStatus} />
            </div>
        </AuthenticatedLayout>
    );
}
