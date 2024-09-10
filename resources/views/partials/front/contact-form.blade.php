<section class="srex-contact srex-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <div class="srex-contact__left">
                    <form action="{{ url('inquiry') }}" method="POST" id="inquiry-form">
                        @csrf
                        <div class="row justify-content-center">
                            <div class="col-md-6 col-12">
                                <input name="name" placeholder="Your Name" type="text"
                                    oninput=checkValidInput(this)>
                                @if ($errors->has('name'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6 col-12">
                                <input name="email" placeholder="Email Address" type="email"
                                    oninput=checkValidInput(this)>
                                @if ($errors->has('email'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('email') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <input placeholder="Your Phone" type="text" name="mobile" required
                                onkeypress="return isNumber(event)">
                            @if ($errors->has('mobile'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('mobile') }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <textarea placeholder="Your Message" id="message" rows="5" name="description" oninput=checkValidInput(this)></textarea>
                            @if ($errors->has('description'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('description') }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <div id="captcha1" class="g-recaptcha" data-sitekey="{{ config('settings.captcha_site_key') }}">
                            </div>
                            <input type="hidden" name="hiddenRecaptcha" id="hiddenRecaptcha">
                            @if ($errors->has('g-recaptcha-response'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('g-recaptcha-response') }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <button type="submit" class="srex-btn srex-btn--secondary">
                                Submit Now
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="srex-contact__right mt-5">
                    <div class="srex-section__head">
                        <h5 class="srex-section__head__badge">
                            <img src="{{ asset('assets/images/badge-icon.svg') }}" alt="Badge Icon">
                            Contact US
                        </h5>
                        <h2 class="srex-section__head__title">Empowering
                            Communities with Solar Energy</h2>
                        <p class="mt-2 mb-4">
                            Green Watt Energy is dedicated to empowering communities with clean, renewable solar energy
                            solutions. Our mission is to create a brighter, sustainable future for everyone by
                            harnessing the power of the sun.
                        </p>

                        <div class="srex-icon-list">
                            <ul>
                                <li>
                                    <i class="fa-solid fa-phone"></i>
                                    <h4>
                                        <a
                                            href="tel:{{ config('settings.rel_number') }}">{{ config('settings.rel_number_display') }}</a>
                                    </h4>
                                </li>
                                <li>
                                    <i class="fa-solid fa-envelope"></i>
                                    <h4>
                                        <a
                                            href="mailto:{{ config('settings.email') }}">{{ config('settings.email') }}</a>
                                    </h4>
                                </li>
                                <li>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <h4>
                                        213, Blue Stone Complex, NR. Shyamdham Mandir, Sarthana Jakatnaka, Surat -
                                        395006
                                    </h4>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
