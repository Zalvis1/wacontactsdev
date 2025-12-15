                @foreach ($promotions as $index => $promotion)
                    <div class="profile-card p-2" id="promotion">

                        <div class="flex">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal{{ $index }}">
                                <img class="mainimage" style="width: 60px; height: 60px !important" alt="Ads Img"
                                    src="{{ asset($promotion->image) }}" />
                            </a>

                            <!-- Modal -->
                            <div class="modal fade" id="imageModal{{ $index }}" tabindex="-1" role="dialog"
                                aria-labelledby="imageModalLabel{{ $index }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="imageModalLabel{{ $index }}">Image
                                                Preview</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <img style="width: 300px; height: 300px;"
                                                src="{{ asset($promotion->image) }}" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center ml_20">
                                <p class="text-dark">{{ $promotion->name }}</p>
                            </div>
                        </div>

                        <div class="flex2">
                            <p class="promotion-description" id="description-{{ $promotion->id }}">
                                @if (strlen($promotion->description) > 100)
                                    <span class="limit">{{ substr($promotion->description, 0, 100) }}
                                        <a href="#" class="read-more text-primary"
                                            onclick="toggleDescription(event, '{{ $promotion->id }}')">Read More</a>
                                    </span>
                                    <span class="full-description" style="display:none;">
                                        {{ $promotion->description }}
                                        <a href="#" class="read-more text-primary"
                                            onclick="toggleDescription(event, '{{ $promotion->id }}')">Read less</a>
                                    </span>
                                @else
                                    {{ $promotion->description }}
                                @endif
                            </p>
                        </div>

                        <div
                            class="mt-auto card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                            <button class="btn btn-success w-100 d-flex align-items-center justify-content-center"
    data-bs-toggle="modal" data-bs-target="#contactModal{{ $index }}"
    onclick='setContactModal(@json([
        "name" => $promotion->name,
        "image_url" => asset($promotion->image),
        "index" => $index
    ]))'>
    <i class="fas fa-user-plus me-2"></i>
    <span class="text-white">Message & Earn</span>
    <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" style="height: 28px; margin-left: 5px;">
    <span>+10</span>
</button>


                        </div>

                    </div>

                    <div class="modal fade" id="contactModal{{ $index }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Contact</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <img id="modalContactImage{{ $index }}"
                                            src="{{ asset($promotion->image) }}" class="rounded-circle me-3"
                                            style="width: 60px; height: 60px !important">
                                        <span id="modalContactName{{ $index }}" class="fw-semibold"></span>
                                    </div>

                                    <form id="addContactForm" action="{{ route('add.contact') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="promotion_id" value="{{ $promotion->id }}">
                                        <input type="hidden" name="external_link" id="externalLink"
                                            value="https://wa.me/{{ $promotion->phone }}?text=from+wacontacts+Save+As+{{ Auth::user()->username }}">

                                        <div class="mb-3">
                                            <label for="whatsappMessage" class="form-label">Message</label>
                                            <input type="text" class="form-control" id="whatsappMessage"
                                                placeholder="e.g. +234..."
                                                value="Hi from wacontacts save as {{ Auth::user()->username }}"
                                                oninput="updateExternalLink()">
                                        </div>

                                        <button type="submit" class="btn btn-success w-100">Send Message</button>
                                    </form>

                                    <script>
                                        // Update external link when the input value changes
                                        function updateExternalLink() {
                                            var message = document.getElementById('whatsappMessage').value;
                                            var encodedMessage = message.replace(/ /g, '+');
                                            var externalLinkField = document.getElementById('externalLink');
                                            externalLinkField.value = "https://wa.me/{{ $promotion->phone }}?text=" + encodedMessage;
                                        }
                                    </script>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
