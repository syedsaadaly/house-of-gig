<section class="contact-sec">
        <div class="container">
            <div class="contact-top">
                <h2 class="mainHead">Create Your Event</h2>
                <p>Fill out the form below to publish your event</p>
            </div>

            <form class="contact-form" method="POST" action="{{ route('event.store') }}"
                enctype="multipart/form-data">
                @csrf

                <div class="row justify-content-center">

                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" name="event_name" class="form-control" placeholder="Event Name" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" name="description" class="form-control" placeholder="Description"
                            required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="date" name="event_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">

                                <select name="location" class="form-control" required>
                                    <option value="" disabled selected>Select a location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                            {{ $location->city }}, {{ $location->state }}, {{ $location->country }}
                                        </option>
                                    @endforeach
                                </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" name="ticket_info" class="form-control" placeholder="Ticket Info">
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <h5>Organizer Info:</h5>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" name="organizer_name" class="form-control" placeholder="Name" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="email" name="organizer_email" class="form-control" placeholder="Email" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" name="organizer_phone" class="form-control" placeholder="Phone Number"
                            required>
                        </div>

                    </div>

                    <div class="col-md-3 text-center">
                        <button type="submit" class="themeBtn">Publish Event</button>
                    </div>

                </div>
            </form>
        </div>
    </section>
