import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import LeadForm from "@/Components/LeadForm";

export default function Edit({ auth, lead, statuses, defaultStatus }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            <Head title="Edit Lead" />

            <div className="p-6">
                <h1 className="text-2xl font-bold mb-6">
                    Edit Lead
                </h1>

                <LeadForm
                    lead={lead}
                    statuses={statuses}
                    defaultStatus={defaultStatus}
                />
            </div>
        </AuthenticatedLayout>
    );
}
