import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { useEffect, useState } from "react";

export default function Index({ leads, filters, filterOptions }) {
   const { auth, errors } = usePage().props;
   const statuses = filterOptions?.statuses || [];
   const sorts = filterOptions?.sorts || [];
   const defaultSort = filterOptions?.defaultSort || sorts[0]?.value || "";

   const [search, setSearch] = useState(filters?.search || "");
   const [status, setStatus] = useState(filters?.status || "");
   const [sort, setSort] = useState(filters?.sort || defaultSort);

   useEffect(() => {
      setSearch(filters?.search || "");
      setStatus(filters?.status || "");
      setSort(filters?.sort || defaultSort);
   }, [filters?.search, filters?.status, filters?.sort, defaultSort]);

   const applyFilters = (e) => {
      e.preventDefault();

      router.post(
         route("leads.filters.store"),
         {
            search,
            status: status || null,
            sort,
         },
         {
            preserveScroll: true,
         }
      );
   };

   const clearFilters = () => {
      router.delete(route("leads.filters.destroy"), {
         preserveScroll: true,
      });
   };

   const deleteLead = (id) => {
      if (confirm("Are you sure you want to delete this lead?")) {
         router.delete(route("leads.destroy", id));
      }
   };

   return (
      <AuthenticatedLayout user={auth?.user}>
         <Head title="Lead Management" />

         <div className="max-w-7xl mx-auto p-6">

            <div className="flex justify-between items-center mb-6">
               <h1 className="text-3xl font-bold">
                  Lead Management
               </h1>

               <Link
                  href={route("leads.create")}
                  className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded"
               >
                  Add Lead
               </Link>
            </div>

            {/* Filters */}

            <form onSubmit={applyFilters} className="mb-6">
               <div className="flex flex-wrap gap-3">

                  <input
                     type="text"
                     placeholder="Search Name or Email"
                     value={search}
                     onChange={(e) => setSearch(e.target.value)}
                     className="border rounded px-3 py-2 w-72"
                  />

                  <select
                     value={status}
                     onChange={(e) => setStatus(e.target.value)}
                     className="border rounded px-3 py-2"
                  >
                     <option value="">All Status</option>
                     {statuses.map((statusOption) => (
                        <option key={statusOption.value} value={statusOption.value}>
                           {statusOption.label}
                        </option>
                     ))}
                  </select>

                  <select
                     value={sort}
                     onChange={(e) => setSort(e.target.value)}
                     className="border rounded px-3 py-2"
                  >
                     {sorts.map((sortOption) => (
                        <option key={sortOption.value} value={sortOption.value}>
                           {sortOption.label}
                        </option>
                     ))}
                  </select>

                  <button
                     type="submit"
                     className="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded"
                  >
                     Apply
                  </button>

                  <button
                     type="button"
                     onClick={clearFilters}
                     className="bg-white hover:bg-gray-50 text-gray-700 px-5 py-2 rounded border"
                  >
                     Clear
                  </button>

               </div>

               {(errors.search || errors.status || errors.sort) && (
                  <div className="mt-2 text-sm text-red-600">
                     {errors.search || errors.status || errors.sort}
                  </div>
               )}
            </form>

            {/* Table */}

            <div className="overflow-x-auto">

               <table className="min-w-full border border-gray-300">

                  <thead className="bg-gray-100">

                     <tr>
                        <th className="border p-3 text-left">Name</th>
                        <th className="border p-3 text-left">Email</th>
                        <th className="border p-3 text-left">Phone</th>
                        <th className="border p-3 text-center">Status</th>
                        <th className="border p-3 text-center">Actions</th>
                     </tr>

                  </thead>

                  <tbody>

                     {leads.data.length > 0 ? (

                        leads.data.map((lead) => (

                           <tr key={lead.id}>

                              <td className="border p-3">
                                 {lead.name}
                              </td>

                              <td className="border p-3">
                                 {lead.email}
                              </td>

                              <td className="border p-3">
                                 {lead.phone}
                              </td>

                              <td className="border p-3 text-center">

                                 <span
                                    className={`px-3 py-1 rounded-full text-white text-sm ${lead.status_badge_class}`}
                                 >
                                    {lead.status_label}
                                 </span>

                              </td>

                              <td className="border p-3 text-center">

                                 <Link
                                    href={route("leads.edit", lead.id)}
                                    className="text-blue-600 hover:underline mr-4"
                                 >
                                    Edit
                                 </Link>

                                 <button
                                    onClick={() => deleteLead(lead.id)}
                                    className="text-red-600 hover:underline"
                                 >
                                    Delete
                                 </button>

                              </td>

                           </tr>

                        ))

                     ) : (

                        <tr>

                           <td
                              colSpan="5"
                              className="text-center p-6"
                           >
                              No Leads Found
                           </td>

                        </tr>

                     )}

                  </tbody>

               </table>

            </div>

            {/* Pagination */}

            <div className="flex flex-wrap gap-2 mt-6">

               {leads.links.map((link, index) => (

                  <button
                     key={index}
                     disabled={!link.url}
                     onClick={() => link.url && router.visit(link.url)}
                     className={`px-3 py-2 border rounded ${link.active
                           ? "bg-blue-600 text-white"
                           : "bg-white"
                        } ${!link.url
                           ? "opacity-50 cursor-not-allowed"
                           : ""
                        }`}
                     dangerouslySetInnerHTML={{
                        __html: link.label,
                     }}
                  />

               ))}

            </div>

         </div>
      </AuthenticatedLayout>
   );
}
