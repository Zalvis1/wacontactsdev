<section class="profile-container">
    <div class="profile-cards">
        @foreach ($active_promotions as $promotion)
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
<script>
    function startCountdown() {
        // Get all elements with the class "countdown"
        const countdownElements = document.querySelectorAll('.countdown');

        // Loop through each element
        countdownElements.forEach((element) => {
            // Get the end date from the data attribute
            const endDate = new Date(element.getAttribute('data-end-date')).getTime();

            // Update the countdown every second
            const countdownInterval = setInterval(() => {
                const now = new Date().getTime();
                const timeRemaining = endDate - now;

                // If the countdown is over, stop it
                if (timeRemaining <= 0) {
                    clearInterval(countdownInterval);
                    element.innerHTML = "Promotion has ended!";
                    return;
                }

                // Calculate days, hours, minutes, and seconds
                const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

                // Display the countdown
                element.innerHTML = `
                    ${days}d ${hours}h ${minutes}m ${seconds}s
                `;
            }, 1000); // Update every second
        });
    }

    // Start the countdown when the page loads
    window.onload = startCountdown;
</script>
