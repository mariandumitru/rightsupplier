<x-guest-layout>
    <section class="bg-gray-100 p-4">
        <div class="max-w-screen-lg mx-auto bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4">{{ __('branding.branding_policies_title') }}</h1>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.ownership_section_title') }}</h2>
                <p class="mb-4">{{ __('branding.ownership_description') }}</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.general_brand_use_title') }}</h2>
                <p class="mb-4">{{ __('branding.general_brand_use_description') }}</p>
                <p class="mb-4">{{ __('branding.unapproved_requests_warning') }}</p>
                <ul class="list-disc ml-6 mb-4">
                    <li>{{ __('branding.unapproved_request_1') }}</li>
                    <li>{{ __('branding.unapproved_request_2') }}</li>
                    <li>{{ __('branding.unapproved_request_3') }}</li>
                    <li>{{ __('branding.unapproved_request_4') }}</li>
                    <li>{{ __('branding.unapproved_request_5') }}</li>
                </ul>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.our_trademarks_title') }}</h2>
                <p class="mb-4">{{ __('branding.our_trademarks_description') }}</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.use_of_rightsupplier_name_title') }}</h2>
                <p class="mb-4">{{ __('branding.use_of_rightsupplier_name_description') }}</p>
                <ul class="list-disc ml-6 mb-4">
                    <li>{{ __('branding.use_of_rightsupplier_example_1') }}</li>
                </ul>
                <p>{{ __('branding.use_of_rightsupplier_name_note') }}</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.rightsupplier_logos_title') }}</h2>

                <div class="mb-4">
                    <h3 class="text-md font-semibold mb-2">{{ __('branding.logo_use_for_subscribers_title') }}</h3>
                    <p class="mb-2">{{ __('branding.logo_use_for_subscribers_description') }}</p>
                    <p class="mb-2">{{ __('branding.logo_use_for_subscribers_guidelines') }}</p>
                    <ul class="list-disc ml-6 mb-2">
                        <li>{{ __('branding.logo_use_guideline_1') }}</li>
                        <li>{{ __('branding.logo_use_guideline_2') }}</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h3 class="text-md font-semibold mb-2">{{ __('branding.logos_for_third_party_developers_title') }}</h3>
                    <p class="mb-2">{{ __('branding.logos_for_third_party_developers_description') }}</p>
                    <p class="mb-2">{{ __('branding.logos_for_third_party_developers_approval') }}</p>
                    <ul class="list-disc ml-6 mb-2">
                        <li>{{ __('branding.logos_for_third_party_api_terms') }}</li>
                        <li>{{ __('branding.logos_for_third_party_compliance') }}</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h3 class="text-md font-semibold mb-2">{{ __('branding.logos_for_partners_title') }}</h3>
                    <p class="mb-2">{{ __('branding.logos_for_partners_description') }}</p>
                    <p>{{ __('branding.logos_for_partners_approval') }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-md font-semibold mb-2">{{ __('branding.logos_for_media_title') }}</h3>
                    <p class="mb-2">{{ __('branding.logos_for_media_description') }}</p>
                </div>

                <div class="mb-4">
                    <h3 class="text-md font-semibold mb-2">{{ __('branding.specific_logo_requests_title') }}</h3>
                    <p>{{ __('branding.specific_logo_requests_description') }}</p>
                </div>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.screenshots_title') }}</h2>
                <p class="mb-4">{{ __('branding.screenshots_use_description') }}</p>
                <p class="mb-4">{{ __('branding.screenshots_restrictions') }}</p>
                <ul class="list-disc ml-6 mb-4">
                    <li>{{ __('branding.screenshot_personal_info_rule') }}</li>
                    <li>{{ __('branding.screenshot_obfuscation_rule') }}</li>
                    <li>{{ __('branding.screenshot_written_permission_rule') }}</li>
                </ul>
                <p>{{ __('branding.screenshots_privacy_policy') }}</p>
            </section>

            <!-- Books or Printed Materials -->
            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.books_printed_materials_title') }}</h2>
                <p class="mb-4">{{ __('branding.books_use_restriction') }}
                    <a href="mailto:support@rightsupplier.eu" class="text-blue-500 underline">support@rightsupplier.eu</a>.</p>
                <p>{{ __('branding.screenshots_reference') }}</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.film_tv_title') }}</h2>
                <p>{{ __('branding.film_tv_use_request') }}
                    <a href="mailto:support@rightsupplier.eu" class="text-blue-500 underline">support@rightsupplier.eu</a>.</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.blogs_title') }}</h2>
                <p class="mb-4">{{ __('branding.blogs_use_restriction') }}</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.manufactured_items_title') }}</h2>
                <p>{{ __('branding.manufactured_items_use_restriction') }}
                    <a href="mailto:support@rightsupplier.eu" class="text-blue-500 underline">support@rightsupplier.eu</a>.</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.use_requirements_and_terms_title') }}</h2>
                <ul class="list-disc ml-6">
                    <li class="mb-2">{{ __('branding.logo_display_requirement') }}</li>
                    <li class="mb-2">{{ __('branding.logo_background_color') }}</li>
                    <li class="mb-2">{{ __('branding.logo_size_guidelines') }}</li>
                    <li class="mb-2">{{ __('branding.no_logo_modification') }}</li>
                    <li class="mb-2">{{ __('branding.no_confusingly_similar_marks') }}</li>
                    <li class="mb-2">{{ __('branding.no_incorporation') }}</li>
                    <li class="mb-2">{{ __('branding.no_generic_use') }}</li>
                    <li class="mb-2">{{ __('branding.no_plural_or_possessive_use') }}</li>
                    <li class="mb-2">{{ __('branding.no_domain_registration') }}</li>
                    <li class="mb-2">{{ __('branding.no_trade_dress_imitation') }}</li>
                    <li class="mb-2">{{ __('branding.no_unauthorized_endorsement') }}</li>
                    <li class="mb-2">{{ __('branding.marks_not_primary_feature') }}</li>
                    <li class="mb-2">{{ __('branding.no_disparagement') }}</li>
                    <li class="mb-2">{{ __('branding.no_violation_of_law') }}</li>
                    <li class="mb-2">{{ __('branding.no_objectionable_use') }}</li>
                    <li class="mb-2">{{ __('branding.marks_attribution_requirement') }}</li>
                    <li class="mb-2">{{ __('branding.right_to_terminate_use') }}</li>
                    <li class="mb-2">{{ __('branding.reservation_of_rights') }}</li>
                    <li class="mb-2">{{ __('branding.marks_warranty_disclaimer') }}</li>
                </ul>
            </section>
            <!-- Additional Information -->
            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.additional_info_title') }}</h2>
                <p class="mb-4">{{ __('branding.guidelines_adherence_requirement') }}</p>
                <p>{{ __('branding.brand_features_permission_contact') }}</p>
            </section>

            <section class="mb-6">
                <h2 class="text-lg font-semibold mb-2">{{ __('branding.faqs_title') }}</h2>
                <ol class="list-decimal ml-6">
                    <li class="mb-4">
                        <h3 class="text-base font-semibold">{{ __('branding.faq_business_card_logo_use') }}</h3>
                    </li>
                    <li class="mb-4">
                        <h3 class="text-base font-semibold">{{ __('branding.faq_rightsupplier_logo_use_allowed') }}</h3>
                    </li>
                    <li class="mb-4">
                        <h3 class="text-base font-semibold">{{ __('branding.faq_logo_on_merchandise') }}</h3>
                    </li>
                    <li class="mb-4">
                        <h3 class="text-base font-semibold">{{ __('branding.faq_name_in_ad_searches') }}</h3>
                    </li>
                    <li class="mb-4">
                        <h3 class="text-base font-semibold">{{ __('branding.faq_different_logo_request') }}</h3>
                    </li>
                    <li>
                        <h3 class="text-base font-semibold">{{ __('branding.faq_report_third_party_violations') }}</h3>
                    </li>
                </ol>
            </section>

        </div>
    </section>
</x-guest-layout>
