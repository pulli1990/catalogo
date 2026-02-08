+(function ($) {
    "use strict";

    function wpbean_fopo_getDeviceType() {
        return "ontouchstart" in window || navigator.maxTouchPoints > 0
            ? "touch"
            : "desktop";
    }

    const deviceType = wpbean_fopo_getDeviceType();

    $(".wpbean_fopo_popup_hystmodal").appendTo(document.body);

    const fopoModal = new HystModal({
        linkAttributeName: "data-hystmodal",
    });

    function wpbean_fopo_trigger_magnificPopup(id) {
        //console.log(id);
        var wrapper = $(document).find(".wpbean_fopo_popup_wrapper_" + id),
            closeonbg = wrapper.data("closeonbg"),
            escapekey = wrapper.data("escapekey"),
            tracking = wrapper.data("tracking");

        fopoModal.config.closeOnOverlay = closeonbg;
        fopoModal.config.closeOnEsc = escapekey;
        fopoModal.config.backscroll = true;

        fopoModal.open("#wpbean_fopo_popup_body_" + id);
        fopoModal.isOpened = true;

        // Track view count (non-blocking)
        if (tracking) {
            wpbean_fopo_track_view(id);
        }
    }

    // Track popup view - once per day with 2-second debouncing
    var wpbean_fopo_track_debounce_timers = {};

    function wpbean_fopo_track_view(popup_id) {
        // Check if already tracked today
        var today = new Date().toDateString();
        var storageKey = "wpbean_fopo_tracked_" + popup_id;
        var lastTracked = localStorage.getItem(storageKey);

        // Only proceed if not tracked today
        if (lastTracked === today) {
            return; // Already tracked today
        }

        // Clear existing debounce timer for this popup
        if (wpbean_fopo_track_debounce_timers[popup_id]) {
            clearTimeout(wpbean_fopo_track_debounce_timers[popup_id]);
        }

        // Set debounce timer - wait 2 seconds before sending
        wpbean_fopo_track_debounce_timers[popup_id] = setTimeout(function () {
            // Double-check localStorage again (user might have opened popup multiple times)
            var currentDay = new Date().toDateString();
            var lastTrackedNow = localStorage.getItem(storageKey);

            if (lastTrackedNow === currentDay) {
                delete wpbean_fopo_track_debounce_timers[popup_id];
                return; // Already tracked
            }

            // Send AJAX request to track view
            $.ajax({
                url: wpbean_fopo_tracking.ajax_url,
                type: "POST",
                data: {
                    action: "wpbean_fopo_track_view",
                    popup_id: popup_id,
                    nonce: wpbean_fopo_tracking.nonce,
                },
                success: function (response) {
                    if (response.success) {
                        // Mark as tracked for today
                        localStorage.setItem(storageKey, currentDay);

                        // Clean up timer reference
                        delete wpbean_fopo_track_debounce_timers[popup_id];

                        // Optional: Log success for debugging
                        // console.log(
                        //     "View tracked for popup #" +
                        //         popup_id +
                        //         ": " +
                        //         response.data.count
                        // );
                    } else {
                        console.error(response.data.message);
                    }
                },
                error: function () {
                    // Clean up timer reference even on error
                    delete wpbean_fopo_track_debounce_timers[popup_id];

                    // Fail silently - don't disrupt user experience
                    console.error(
                        "Failed to track view for popup #" + popup_id
                    );
                },
            });
        }, 2000); // Wait 2 seconds before sending
    }

    // Save a automatic trigger
    function wpbean_fopo_automatic_trigger_save(trigger) {
        if (
            typeof localStorage != "undefined" &&
            trigger.automatic_trigger_save == "on"
        ) {
            localStorage.setItem(
                "wpbean_fopo_automatic_trigger_seeen" + trigger.id,
                "yes"
            );
        }
    }

    // Check if popup should be shown based on schedule [date format: 2025-12-25 23:59:59]
    function wpbean_fopo_check_schedule(trigger) {
        // If scheduling is not enabled, always show
        if (!trigger.schedule_enabled) {
            return true;
        }

        const now = new Date();

        // Parse start date from datetime-local format (2025-12-06T15:17)
        if (trigger.schedule_start && trigger.schedule_start !== "") {
            const startDate = new Date(trigger.schedule_start);

            // Check if date parsing was successful
            if (!isNaN(startDate.getTime())) {
                if (now < startDate) {
                    return false; // Too early - popup should not show yet
                }
            }
        }

        // Parse end date (optional)
        if (trigger.schedule_end && trigger.schedule_end !== "") {
            const endDate = new Date(trigger.schedule_end);

            // Check if date parsing was successful
            if (!isNaN(endDate.getTime())) {
                if (now > endDate) {
                    return false; // Too late - popup schedule has ended
                }
            }
        }

        return true; // Within schedule or no schedule restrictions
    }

    // Button click Trigger.
    $(document).on("click", ".wpbean_fopo_init_popup", function (e) {
        e.preventDefault();
        var id = $(this).data("id");
        //console.log(id)
        wpbean_fopo_trigger_magnificPopup(id);
    });

    // Image Trigger on Click.
    $(document).on(
        "click",
        ".wpbean_fopo_popup_image_init_click",
        function (e) {
            e.preventDefault();
            var id = $(this).data("id");
            wpbean_fopo_trigger_magnificPopup(id);
        }
    );

    $(document)
        .find(".wpbean_fopo_popup_image_init_hover")
        .on("mouseenter", function (e) {
            e.preventDefault();
            var id = $(this).data("id");
            wpbean_fopo_trigger_magnificPopup(id);
        });

    if (typeof wpbean_fopo_Auto_Triggers != "undefined") {
        $.each(wpbean_fopo_Auto_Triggers, function (index, trigger) {
            // console.log(trigger);
            if (trigger.poopup_trigger_type == "custom_css_class") {
                $(document).on(
                    trigger.css_trigger_type,
                    trigger.css_classes,
                    function (e) {
                        e.preventDefault();
                        wpbean_fopo_trigger_magnificPopup(trigger.id);
                    }
                );
            }

            if (
                trigger.poopup_trigger_type == "automatic" &&
                wpbean_fopo_check_schedule(trigger)
            ) {
                if (typeof localStorage != "undefined") {
                    var trigger_seeen = localStorage.getItem(
                        "wpbean_fopo_automatic_trigger_seeen" + trigger.id
                    );
                } else {
                    var trigger_seeen = "no";
                }

                if (trigger.automatic_trigger_save == "off") {
                    var trigger_seeen = "no";
                }

                if (
                    $(document).find(".wpbean_fopo_popup_wrapper_" + trigger.id)
                        .length > 0
                ) {
                    // On page Load
                    if (
                        trigger.automatic_trigger_type == "page_load" &&
                        trigger_seeen != "yes" &&
                        deviceType == trigger.auto_trigger_visibility
                    ) {
                        $(window).on("load", function () {
                            wpbean_fopo_trigger_magnificPopup(trigger.id);
                            if (
                                typeof localStorage != "undefined" &&
                                trigger.automatic_trigger_save == "on"
                            ) {
                                localStorage.setItem(
                                    "wpbean_fopo_automatic_trigger_seeen" +
                                        trigger.id,
                                    "yes"
                                );
                            }
                        });
                    }

                    // On page Load and a delay
                    if (
                        trigger.automatic_trigger_type == "page_load_delay" &&
                        trigger_seeen != "yes" &&
                        deviceType == trigger.auto_trigger_visibility
                    ) {
                        setTimeout(function () {
                            wpbean_fopo_trigger_magnificPopup(trigger.id);
                            if (
                                typeof localStorage != "undefined" &&
                                trigger.automatic_trigger_save == "on"
                            ) {
                                localStorage.setItem(
                                    "wpbean_fopo_automatic_trigger_seeen" +
                                        trigger.id,
                                    "yes"
                                );
                            }
                        }, trigger.automatic_trigger_delay);
                    }

                    // On page scroll to a position
                    if (
                        trigger.automatic_trigger_type == "scroll_position" &&
                        deviceType == trigger.auto_trigger_visibility &&
                        trigger_seeen != "yes"
                    ) {
                        var scroll_init = true;
                        $(document).scroll(function () {
                            var scroll = $(this).scrollTop();

                            if (
                                scroll >= 500 &&
                                scroll_init &&
                                trigger_seeen != "yes"
                            ) {
                                wpbean_fopo_trigger_magnificPopup(trigger.id);
                                scroll_init = false;
                                wpbean_fopo_automatic_trigger_save(trigger);
                            }
                        });
                    }

                    // On page leaving
                    if (
                        trigger.automatic_trigger_type == "page_leaving" &&
                        trigger_seeen != "yes" &&
                        deviceType == trigger.auto_trigger_visibility
                    ) {
                        $(document).on("mouseleave", function (e) {
                            if (e.clientY <= 0 && fopoModal.isOpened != true) {
                                // Mouse left at the top of the viewport
                                wpbean_fopo_trigger_magnificPopup(trigger.id);
                                wpbean_fopo_automatic_trigger_save(trigger);
                            }
                        });
                    }
                }
            }
        });
    }
})(jQuery);
