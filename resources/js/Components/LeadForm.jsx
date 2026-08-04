import { useForm } from "@inertiajs/react";

export default function LeadForm({ lead = null, statuses = [], defaultStatus = "" }) {
    const { data, setData, post, put, processing, errors } = useForm({
        name: lead?.name || "",
        email: lead?.email || "",
        phone: lead?.phone || "",
        status: lead?.status || defaultStatus || statuses[0]?.value || "",
    });

    const submit = (e) => {
        e.preventDefault();

        if (lead) {
            put(route("leads.update", lead.id));
        } else {
            post(route("leads.store"));
        }
    };

    return (
        <form onSubmit={submit} className="space-y-4">

            <div>
                <label>Name</label>

                <input
                    className="w-full border rounded p-2"
                    value={data.name}
                    onChange={(e) => setData("name", e.target.value)}
                />

                {errors.name && (
                    <p className="text-red-500">{errors.name}</p>
                )}
            </div>

            <div>
                <label>Email</label>

                <input
                    className="w-full border rounded p-2"
                    value={data.email}
                    onChange={(e) => setData("email", e.target.value)}
                />

                {errors.email && (
                    <p className="text-red-500">{errors.email}</p>
                )}
            </div>

            <div>
                <label>Phone</label>

                <input
                    className="w-full border rounded p-2"
                    value={data.phone}
                    onChange={(e) => setData("phone", e.target.value)}
                />

                {errors.phone && (
                    <p className="text-red-500">{errors.phone}</p>
                )}
            </div>

            <div>
                <label>Status</label>

                <select
                    className="w-full border rounded p-2"
                    value={data.status}
                    onChange={(e) => setData("status", e.target.value)}
                >
                    {statuses.map((status) => (
                        <option key={status.value} value={status.value}>
                            {status.label}
                        </option>
                    ))}
                </select>

                {errors.status && (
                    <p className="text-red-500">{errors.status}</p>
                )}
            </div>

            <button
                disabled={processing}
                className="bg-blue-600 text-white px-5 py-2 rounded"
            >
                {lead ? "Update Lead" : "Create Lead"}
            </button>

        </form>
    );
}
