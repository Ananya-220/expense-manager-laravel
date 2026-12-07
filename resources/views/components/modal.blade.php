@props(['id', 'title'])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content shadow border-0 rounded-lg">

            <div class="modal-header border-bottom">

                <h4 class="modal-title font-weight-bold text-dark" id="{{ $id }}Label">
                    {{ $title }}
                </h4>

                <button type="button"
                        class="close text-secondary"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true" style="font-size:28px;">&times;</span>

                </button>

            </div>

            <div class="modal-body">

                {{ $slot }}

            </div>

        </div>

    </div>

</div>
