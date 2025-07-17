@extends('layouts.front')
@section('style')
<style>
        .bg-light-green {
    background-color: #f1fdf5;
}

.nav-tabs .nav-link {
    border: none;
    color: #333;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    margin: 0 0.5rem;
    background: none;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link.active {
    color: #27ae60;
    border-bottom: 2px solid #27ae60;
}

.accordion-button:focus {
    box-shadow: none !important;
    border-color: transparent !important;
    outline: none !important;
}

.accordion-button:not(.collapsed) {
    background-color: #e6f5ed;
    color: #27ae60;
    border-color: transparent;
}
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.nav-link').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.nav-link').forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                document.querySelectorAll('.faq-tab-content').forEach(content => content.style.display = 'none');
                const selectedTab = this.getAttribute('data-tab');
                document.getElementById(selectedTab).style.display = 'block';
            });
        });
    });
</script>
@endsection

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>Faq</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->
    <!--  Latest PortFolio Start -->
    <section class="faq-section py-5 bg-light-green">
        <div class="container">
            <!-- Navigation Tabs -->
            <ul class="nav nav-tabs justify-content-center border-0 mb-4" id="faqTabs">
                <li class="nav-item">
                    <a class="nav-link active" data-tab="ground-mounted">GROUND MOUNTED PROJECT</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-tab="industrial-rooftop">INDUSTRIAL ROOFTOP</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-tab="residential-rooftop">RESIDENTIAL ROOFTOP</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-tab="solar-pump">SOLAR WATER PUMP</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-tab="maintenance">SOLAR PLANT OPERATION AND MAINTENANCE</a>
                </li>
            </ul>

            <!-- FAQ Accordions -->


            <div class="faq-tab-content active" id="ground-mounted">
                <div class="accordion" id="accordionGround">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button" type="button"
                                data-bs-toggle="collapse" data-bs-target="#g1">What Is A Ground–Mount Solar?</button></h2>
                        <div id="g1" class="accordion-collapse collapse show" data-bs-parent="#accordionGround">
                            <div class="accordion-body">These are solar panels installed on the ground, ideal for properties
                                with extra land space.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#g2">Are Ground-Mount Installations
                                Costlier?</button></h2>
                        <div id="g2" class="accordion-collapse collapse" data-bs-parent="#accordionGround">
                            <div class="accordion-body">Yes, they usually require more materials for mounting and groundwork
                                preparation.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#g3">Can I Install Them On Uneven Land?</button>
                        </h2>
                        <div id="g3" class="accordion-collapse collapse" data-bs-parent="#accordionGround">
                            <div class="accordion-body">Yes, with customized mounting structures, installation on uneven
                                terrain is possible.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#g4">Do They Require More Maintenance?</button>
                        </h2>
                        <div id="g4" class="accordion-collapse collapse" data-bs-parent="#accordionGround">
                            <div class="accordion-body">No, they are easier to access and clean compared to rooftop panels.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#g5">Are They Suitable For Residential
                                Use?</button></h2>
                        <div id="g5" class="accordion-collapse collapse" data-bs-parent="#accordionGround">
                            <div class="accordion-body">Yes, if there’s sufficient yard or open space available on the
                                property.</div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="faq-tab-content" id="industrial-rooftop" style="display: none;">
                <div class="accordion" id="accordionIndustrial">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button" type="button"
                                data-bs-toggle="collapse" data-bs-target="#i1">What Is Industrial Rooftop Solar?</button>
                        </h2>
                        <div id="i1" class="accordion-collapse collapse show" data-bs-parent="#accordionIndustrial">
                            <div class="accordion-body">It refers to solar panels installed on the rooftops of factories or
                                warehouses to generate electricity.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#i2">What Are The Advantages?</button></h2>
                        <div id="i2" class="accordion-collapse collapse" data-bs-parent="#accordionIndustrial">
                            <div class="accordion-body">Reduces operational costs, tax incentives, and boosts ESG scores.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#i3">Can I Monitor Power Generation?</button>
                        </h2>
                        <div id="i3" class="accordion-collapse collapse" data-bs-parent="#accordionIndustrial">
                            <div class="accordion-body">Yes, modern inverters and apps allow real-time energy monitoring.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#i4">Is The System Scalable?</button></h2>
                        <div id="i4" class="accordion-collapse collapse" data-bs-parent="#accordionIndustrial">
                            <div class="accordion-body">Yes, you can expand the installation based on your energy demands.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#i5">How Long Does Installation Take?</button>
                        </h2>
                        <div id="i5" class="accordion-collapse collapse" data-bs-parent="#accordionIndustrial">
                            <div class="accordion-body">Most installations are completed within 15–30 days depending on
                                size.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="faq-tab-content" id="residential-rooftop" style="display: none;">
                <div class="accordion" id="accordionResidential">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button" type="button"
                                data-bs-toggle="collapse" data-bs-target="#r1">Can I Use Solar At My Home?</button></h2>
                        <div id="r1" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionResidential">
                            <div class="accordion-body">Yes, residential rooftops are ideal for solar panel installation.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#r2">Is It Safe During Rain?</button></h2>
                        <div id="r2" class="accordion-collapse collapse" data-bs-parent="#accordionResidential">
                            <div class="accordion-body">Yes, all systems are waterproof and safe during extreme weather.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#r3">Do I Need Government Approval?</button>
                        </h2>
                        <div id="r3" class="accordion-collapse collapse" data-bs-parent="#accordionResidential">
                            <div class="accordion-body">Most states require a net metering application before installation.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#r4">How Much Can I Save?</button></h2>
                        <div id="r4" class="accordion-collapse collapse" data-bs-parent="#accordionResidential">
                            <div class="accordion-body">You can save 70–90% on your monthly electricity bills.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#r5">What Is The Life Of A System?</button></h2>
                        <div id="r5" class="accordion-collapse collapse" data-bs-parent="#accordionResidential">
                            <div class="accordion-body">Panels have a life span of 25+ years with proper maintenance.</div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="faq-tab-content" id="solar-pump" style="display: none;">
                <div class="accordion" id="accordionPump">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sp1">What Is A Solar Water Pump?</button></h2>
                        <div id="sp1" class="accordion-collapse collapse show" data-bs-parent="#accordionPump">
                            <div class="accordion-body">It uses solar power to operate water pumps for irrigation and
                                domestic needs.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sp2">What Types Are Available?</button></h2>
                        <div id="sp2" class="accordion-collapse collapse" data-bs-parent="#accordionPump">
                            <div class="accordion-body">There are surface, submersible, and floating solar pumps available.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sp3">Is It Suitable For Deep Wells?</button>
                        </h2>
                        <div id="sp3" class="accordion-collapse collapse" data-bs-parent="#accordionPump">
                            <div class="accordion-body">Yes, submersible solar pumps can draw water from deep borewells.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sp4">Can It Be Used In Rainy Season?</button>
                        </h2>
                        <div id="sp4" class="accordion-collapse collapse" data-bs-parent="#accordionPump">
                            <div class="accordion-body">Yes, battery or hybrid systems ensure performance even on cloudy
                                days.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sp5">Do I Need A Battery Backup?</button></h2>
                        <div id="sp5" class="accordion-collapse collapse" data-bs-parent="#accordionPump">
                            <div class="accordion-body">It depends on usage time. Direct sunlight pumps don’t need
                                batteries during the day.</div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="faq-tab-content" id="maintenance" style="display: none;">
                <div class="accordion" id="accordionMaintenance">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button" type="button"
                                data-bs-toggle="collapse" data-bs-target="#m1">What Is O&M In Solar?</button></h2>
                        <div id="m1" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionMaintenance">
                            <div class="accordion-body">O&M stands for Operation & Maintenance — essential for long-term
                                solar performance.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#m2">How Often Should Panels Be
                                Cleaned?</button></h2>
                        <div id="m2" class="accordion-collapse collapse" data-bs-parent="#accordionMaintenance">
                            <div class="accordion-body">Every 15–30 days, especially in dusty areas, to maintain
                                efficiency.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#m3">What Are AMC Services?</button></h2>
                        <div id="m3" class="accordion-collapse collapse" data-bs-parent="#accordionMaintenance">
                            <div class="accordion-body">AMC stands for Annual Maintenance Contract which includes
                                inspections, repairs, and reporting.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#m4">Can I Monitor My System Remotely?</button>
                        </h2>
                        <div id="m4" class="accordion-collapse collapse" data-bs-parent="#accordionMaintenance">
                            <div class="accordion-body">Yes, most systems support IoT-based apps for remote monitoring.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#m5">Does O&M Include Battery Check?</button>
                        </h2>
                        <div id="m5" class="accordion-collapse collapse" data-bs-parent="#accordionMaintenance">
                            <div class="accordion-body">Yes, it includes checking inverters, battery performance, and
                                wiring health.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
