@php
    $faqData = getFaqs($contentMain->faqs);
@endphp
@if($faqData)
    <div class="section-padding faqs_elements">
        <div class="container relative z-1">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <p class="subtitle">
                            <i class="fal fa-book"></i>
                            Faqs
                        </p>
                        <h3 class="title">Frequently Asked Questions</h3>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12">
                    @if(count($faqData) > 1)
                        <ul class="nav nav-tabs style_3" style="">
                            @foreach($faqData as $key => $value)
                                <li class="nav-item">
                                    <a href="#{{ $key }}" class="nav-link {{ $key == 0 ? 'active' : '' }}"
                                        data-toggle="tab">{{ explode('-', $value['name'])[1] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="tab-content" style="">
                        @foreach($faqData as $key => $faqs)
                            <div class="tab-pane {{ $key == 0 ? 'active' : '' }}" id="{{ $key }}">
                                <div class="accordion accordion-style style_2 mb-xl-30" id="{{ $key }}accordion">
                                    @foreach($faqs['value'] as $key => $faq)
                                        <div class="card">
                                            <div class="card-header" data-bs-toggle="collapse" data-bs-target="#faq_item_{{ $key }}"
                                                aria-expanded="false" aria-controls="faq_item_{{ $key }}">
                                                <button class="btn btn-link" type="button">
                                                    {{ $faq->question }} </button>
                                            </div>
                                            <div id="faq_item_{{ $key }}" class="collapse" aria-labelledby="faq_item_{{ $key }}">
                                                <div class="card-body">
                                                    {!! $faq->answer !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif