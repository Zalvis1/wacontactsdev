<x-app-layout>

    <div class="px-6 py-8">
        {{-- ✅ Breadcrumb + Create Button --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
            <nav class="text-sm text-gray-600 dark:text-gray-400">
                <ol class="flex flex-wrap gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a></li>
                    <li>/</li>
                    <li class="text-emerald-600 font-semibold">Promotions</li>
                </ol>
            </nav>

            <a href="{{ route('promotion.index') }}"
               class="inline-flex items-center bg-emerald-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow hover:bg-emerald-700 transition-transform hover:scale-105">
                + Create New
            </a>
        </div>

        {{-- ✅ Promotions Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- 🔹 Active Promotions --}}
            @foreach ($active_promotions as $promotion)
                <div class="bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl shadow-sm hover:shadow-md transition-all duration-300">
                    <div class="p-5 flex flex-col space-y-4">

                        {{-- 🧑 Avatar + Name --}}
                        <div class="flex items-center gap-3">
                            <img loading="lazy" src="{{ asset('public/' . $promotion->image) }}" alt="Avatar"
                                 class="w-10 h-10 rounded-full object-cover">
                            <h3 class="text-lg font-bold text-gray-700 dark:text-gray-200">{{ $promotion->name }}</h3>
                        </div>

                        {{-- 📸 Image --}}
                        <img loading="lazy" src="{{ asset('public/' . $promotion->image) }}" alt="Promotion Image"
                             class="w-full rounded-lg object-cover h-44 cursor-pointer">

                        {{-- 📝 Description --}}
                        <p class="text-gray-600 dark:text-gray-400 text-sm" id="desc-{{ $promotion->id }}">
                            {{ Str::limit($promotion->description ?? 'No description available.', 100) }}
                            @if (strlen($promotion->description ?? '') > 100)
                                <span class="text-emerald-600 font-semibold cursor-pointer select-none"
                                      onclick="toggleReadMore({{ $promotion->id }})">
                                    Read More
                                </span>
                            @endif
                        </p>

                        {{-- 🔗 Link --}}
                        <p class="text-sm text-gray-700 dark:text-gray-300 break-words">
                            <span class="font-medium">Link:</span>
                            <a href="https://wa.me/{{ $promotion->phone }}" class="text-blue-600 hover:underline">
                                https://wa.me/{{ $promotion->phone }}
                            </a>
                        </p>

                        {{-- ⏳ Countdown --}}
                        <div class="countdown text-sm font-semibold" data-end-date="{{ $promotion->expires_at }}"></div>

                        {{-- 🛠 Action Buttons --}}
                        <div class="flex gap-3 mt-3">
                            <button type="button"
                                    class="flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition-transform hover:scale-105"
                                    data-modal-target="editModal{{ $promotion->id }}"
                                    data-modal-toggle="editModal{{ $promotion->id }}">
                                <i class="fas fa-edit mr-2"></i> Edit
                            </button>

                            <form action="{{ route('promotion.destroy', $promotion->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this promotion?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="flex items-center justify-center bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition-transform hover:scale-105">
                                    <i class="fas fa-trash mr-2"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ✳️ Edit Modal --}}
                <div id="editModal{{ $promotion->id }}" tabindex="-1"
                     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
                    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg w-full max-w-md p-6">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Edit Confirmation</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            Are you sure you want to edit
                            <strong>{{ $promotion->name }}</strong>?
                        </p>

                        <div class="flex justify-end gap-3">
                            <button type="button"
                                    class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 px-4 py-2 rounded-lg text-sm"
                                    data-modal-hide="editModal{{ $promotion->id }}">
                                Cancel
                            </button>
                            <form action="{{ route('promotion.edit', $promotion->id) }}" method="GET">
                                @csrf
                                <button type="submit"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                    Confirm
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- 🔸 Group Promotions --}}
            @foreach ($group_promotions as $group)
                <div class="bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-xl shadow-sm hover:shadow-md transition-all duration-300">
                    <div class="p-5 flex flex-col space-y-4">

                        <div class="flex items-center gap-3">
                            <img loading="lazy" loading="lazy" src="{{ asset('public/' . $group->image) }}" alt="Avatar"
                                 class="w-10 h-10 rounded-full object-cover">
                            <h3 class="text-lg font-bold text-gray-700 dark:text-gray-200">{{ $group->name }}</h3>
                        </div>

                        <img src="{{ asset('public/' . $group->image) }}" alt="Group Promotion"
                             class="w-full rounded-lg object-cover h-44 cursor-pointer">

                        <p class="text-gray-600 dark:text-gray-400 text-sm" id="desc-group-{{ $group->id }}">
                            {{ Str::limit($group->description ?? 'No description available.', 100) }}
                            @if (strlen($group->description ?? '') > 100)
                                <span class="text-emerald-600 font-semibold cursor-pointer select-none"
                                      onclick="toggleReadMoreGroup({{ $group->id }})">
                                    Read More
                                </span>
                            @endif
                        </p>

                        <p class="text-sm text-gray-700 dark:text-gray-300 break-words">
                            <span class="font-medium">Link:</span>
                            <a href="{{ $group->link }}" class="text-blue-600 hover:underline">
                                {{ $group->link }}
                            </a>
                        </p>

                        <div class="countdown text-sm font-semibold" data-end-date="{{ $group->expires_at }}"></div>

                        <div class="flex gap-3 mt-3">
                            <button type="button"
                                    class="flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition-transform hover:scale-105"
                                    data-modal-target="editGroupModal{{ $group->id }}"
                                    data-modal-toggle="editGroupModal{{ $group->id }}">
                                <i class="fas fa-edit mr-2"></i> Edit
                            </button>

                            <form action="{{ route('promotion.destroy', $group->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this group promotion?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="flex items-center justify-center bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition-transform hover:scale-105">
                                    <i class="fas fa-trash mr-2"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ✳️ Edit Group Modal --}}
                <div id="editGroupModal{{ $group->id }}" tabindex="-1"
                     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
                    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg w-full max-w-md p-6">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Edit Confirmation</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            Are you sure you want to edit <strong>{{ $group->name }}</strong>?
                        </p>

                        <div class="flex justify-end gap-3">
                            <button type="button"
                                    class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 px-4 py-2 rounded-lg text-sm"
                                    data-modal-hide="editGroupModal{{ $group->id }}">
                                Cancel
                            </button>
                            <form action="{{ route('groupromotion.edit', $group->id) }}" method="GET">
                                @csrf
                                <button type="submit"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                    Confirm
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="my-8">
    {{ $active_promotions->links() }}
</div>

        </div>
    </div>

    {{-- ✅ JS Functionality --}}
    <script>
        function toggleReadMore(id) {
            const desc = document.getElementById('desc-' + id);
            if (!desc) return;
            if (desc.dataset.expanded === 'true') {
                desc.innerHTML = desc.dataset.shortText +
                    ' <span class="text-emerald-600 font-semibold cursor-pointer" onclick="toggleReadMore(' + id + ')">Read More</span>';
                desc.dataset.expanded = 'false';
            } else {
                desc.innerHTML = desc.dataset.fullText +
                    ' <span class="text-emerald-600 font-semibold cursor-pointer" onclick="toggleReadMore(' + id + ')">Read Less</span>';
                desc.dataset.expanded = 'true';
            }
        }

        function toggleReadMoreGroup(id) {
            const desc = document.getElementById('desc-group-' + id);
            if (!desc) return;
            if (desc.dataset.expanded === 'true') {
                desc.innerHTML = desc.dataset.shortText +
                    ' <span class="text-emerald-600 font-semibold cursor-pointer" onclick="toggleReadMoreGroup(' + id + ')">Read More</span>';
                desc.dataset.expanded = 'false';
            } else {
                desc.innerHTML = desc.dataset.fullText +
                    ' <span class="text-emerald-600 font-semibold cursor-pointer" onclick="toggleReadMoreGroup(' + id + ')">Read Less</span>';
                desc.dataset.expanded = 'true';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            @foreach ($active_promotions as $promotion)
                const desc{{ $promotion->id }} = document.getElementById('desc-{{ $promotion->id }}');
                if (desc{{ $promotion->id }}) {
                    desc{{ $promotion->id }}.dataset.shortText = {!! json_encode(Str::limit($promotion->description ?? 'No description available.', 100)) !!};
                    desc{{ $promotion->id }}.dataset.fullText = {!! json_encode($promotion->description ?? 'No description available.') !!};
                    desc{{ $promotion->id }}.dataset.expanded = 'false';
                }
            @endforeach

            @foreach ($group_promotions as $group)
                const descGroup{{ $group->id }} = document.getElementById('desc-group-{{ $group->id }}');
                if (descGroup{{ $group->id }}) {
                    descGroup{{ $group->id }}.dataset.shortText = {!! json_encode(Str::limit($group->description ?? 'No description available.', 100)) !!};
                    descGroup{{ $group->id }}.dataset.fullText = {!! json_encode($group->description ?? 'No description available.') !!};
                    descGroup{{ $group->id }}.dataset.expanded = 'false';
                }
            @endforeach

            startCountdown();
        });

        function startCountdown() {
            const countdownElements = document.querySelectorAll('.countdown');
            countdownElements.forEach((element) => {
                const endDate = new Date(element.dataset.endDate).getTime();
                const interval = setInterval(() => {
                    const now = new Date().getTime();
                    const diff = endDate - now;
                    if (diff <= 0) {
                        clearInterval(interval);
                        element.textContent = 'Promotion has ended!';
                        element.classList.add('text-red-500');
                        return;
                    }
                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                    element.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
                    element.classList.add('text-emerald-600');
                }, 1000);
            });
        }

        // Modal toggle behavior (for Tailwind)
        document.querySelectorAll('[data-modal-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const target = document.getElementById(button.dataset.modalTarget);
                target.classList.remove('hidden');
            });
        });
        document.querySelectorAll('[data-modal-hide]').forEach(button => {
            button.addEventListener('click', () => {
                const target = document.getElementById(button.dataset.modalHide);
                target.classList.add('hidden');
            });
        });
    </script>

</x-app-layout>
