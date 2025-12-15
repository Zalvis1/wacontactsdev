@foreach ($grouppromotions as $index => $promotion)
    <div class="profile-card p-2" id="grouppromotion">

        <div class="flex">
            <a href="#" data-bs-toggle="modal" data-bs-target="#groupimageModal{{ $index }}">
                <img class="mainimage" style="width: 60px; height: 60px !important" alt="User avatar"
                    src="{{ asset($promotion->image) }}" />
            </a>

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

        <div class="add-button">
            <div class="add-btn btn btn-success" data-bs-toggle="modal"
                data-bs-target="#joinGroupModal{{ $index }}">
                <i class="fas fa-users me-2"></i>
                <p class="text-white"> Join & Earn </p>
                <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints"
                    style="height: 28px; margin-left: 5px;">
                +20
            </div>
        </div>

        {{-- group image modal --}}
        <div class="modal fade" id="groupimageModal{{ $index }}" tabindex="-1" role="dialog"
            aria-labelledby="groupimageModalLabel{{ $index }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="groupimageModalLabel{{ $index }}">Image
                            Preview</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <img style="width: 300px; height: 300px;" src="{{ asset($promotion->image) }}"
                            alt="">
                    </div>
                </div>
            </div>
        </div>

        <!-- Join Group Modal -->
        <div class="modal fade" id="joinGroupModal{{ $index }}" tabindex="-1" role="dialog"
            aria-labelledby="joinGroupModalLabel{{ $index }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Join Group</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="flex1-modal">
                            <img style="width: 60px; height: 60px;" alt="User avatar"
                                src="{{ asset($promotion->image) }}" />
                        </div>
                        <p class="flex2-modal">Join: <span class="text-dark">{{ $promotion->name }}</span></p><br>
                        <form id="joinGroupForm" action="{{ route('join.group') }}" method="POST">
                            @csrf
                            <input type="hidden" name="grouppromotion_id" value="{{ $promotion->id }}">
                            <input type="hidden" name="external_link" value="{{ $promotion->link }}">
                            <button type="submit" class="btn btn-success">Join Group</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endforeach
