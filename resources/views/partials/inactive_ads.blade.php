<section class="profile-container">
    <div class="profile-cards">
        @foreach ($inactive_promotions as $promotion)
            <div class="profile-card">
                <div class="flex1">
                    <img alt="Image" height="60" src="{{ asset($promotion->image) }}" width="60" />
                </div>
                <div class="flex2">
                    <p>
                        {{ $promotion->name }}
                    </p>
                    <p>
                        @php
                            $endDate = now()->add($promotion->duration); // Example: Add 7 days to the current date
                        @endphp

                        <div class="countdown" data-end-date="{{ $endDate->toDateTimeString() }}"></div>
                    </p>
                </div>
                <a href="{{ route('promotion.edit', $promotion->id) }}" class="btn"
                    style="border-radius: 0.375rem; padding: 5px;">Edit</a>
                <form action="{{ route('promotion.destroy', $promotion->id) }}" method="POST"
                    style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn"
                        style=" border: red; border-radius: 0.375rem; padding: 6px; background-color: black;">Delete</button>
                </form>

            </div>
        @endforeach
    </div>
</section>
