document.addEventListener('DOMContentLoaded', () => {
  // The shared header appears before each page's main landmark.
  // Give the skip link a stable, focusable destination on every rendered route.
  const main = document.querySelector('main');
  if (main) {
    if (!main.id) main.id = 'main-content';
    if (!main.hasAttribute('tabindex')) main.setAttribute('tabindex', '-1');
  }

  // Progressive enhancement for photo storytelling. No autoplay: guests control the pace.
  document.querySelectorAll('[data-photo-carousel]').forEach((carousel) => {
    if (carousel.dataset.photoCarouselInitialized === 'true') return;

    const slides = Array.from(carousel.querySelectorAll('[data-photo-carousel-slide]'));
    const controls = carousel.querySelector('[data-photo-carousel-controls]');
    const status = carousel.querySelector('[data-photo-carousel-status]');
    const previous = carousel.querySelector('[data-photo-carousel-prev]');
    const next = carousel.querySelector('[data-photo-carousel-next]');
    if (slides.length < 2 || !controls || !status || !previous || !next) return;

    let activeIndex = 0;
    const showSlide = (nextIndex, decodeActiveImage = false) => {
      activeIndex = (nextIndex + slides.length) % slides.length;
      slides.forEach((slide, index) => {
        const isActive = index === activeIndex;
        slide.hidden = !isActive;
        slide.setAttribute('aria-hidden', String(!isActive));
      });
      status.textContent = 'Photo ' + (activeIndex + 1) + ' of ' + slides.length;

      // Keep initial loading lazy. After explicit guest navigation, decode only
      // the newly active image so the selected photo is ready to render.
      if (decodeActiveImage) {
        const image = slides[activeIndex].querySelector('img');
        if (image && !(image.complete && image.naturalWidth > 0) && typeof image.decode === 'function') {
          image.decode().catch(() => {});
        }
      }
    };

    previous.addEventListener('click', () => showSlide(activeIndex - 1, true));
    next.addEventListener('click', () => showSlide(activeIndex + 1, true));
    carousel.addEventListener('keydown', (event) => {
      if (event.altKey || event.ctrlKey || event.metaKey) return;
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        showSlide(activeIndex - 1, true);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        showSlide(activeIndex + 1, true);
      }
    });

    carousel.dataset.photoCarouselInitialized = 'true';
    carousel.classList.add('is-ready');
    showSlide(0);
    controls.hidden = false;
  });

  // The fixed mobile action dock can cover the Directions arrival essentials card.
  // Suppress it only while its viewport strip would obscure that card; the hero's
  // Call, WhatsApp and Maps actions remain available, and the dock returns afterwards.
  const arrivalQuickCard = document.querySelector('.arrival-quick-card');
  const mobileCtaDock = document.querySelector('.mobile-cta');
  if (arrivalQuickCard && mobileCtaDock) {
    const compactViewport = window.matchMedia('(max-width: 1080px)');
    let dockHeight = Math.max(58, mobileCtaDock.getBoundingClientRect().height);
    let dockUpdateFrame = 0;

    const clearArrivalDockSuppression = () => {
      mobileCtaDock.classList.remove('is-suppressed-by-arrival-card');
      mobileCtaDock.removeAttribute('aria-hidden');
      mobileCtaDock.removeAttribute('inert');
    };

    const updateArrivalDockSuppression = () => {
      dockUpdateFrame = 0;
      if (!compactViewport.matches || mobileCtaDock.contains(document.activeElement)) {
        clearArrivalDockSuppression();
        return;
      }

      const dockBounds = mobileCtaDock.getBoundingClientRect();
      if (dockBounds.height > 0) dockHeight = dockBounds.height;

      const cardBounds = arrivalQuickCard.getBoundingClientRect();
      const dockTop = Math.max(0, window.innerHeight - dockHeight);
      const overlapsDock = cardBounds.left < window.innerWidth &&
        cardBounds.right > 0 &&
        cardBounds.top < window.innerHeight &&
        cardBounds.bottom > dockTop;

      if (overlapsDock) {
        mobileCtaDock.classList.add('is-suppressed-by-arrival-card');
        mobileCtaDock.setAttribute('aria-hidden', 'true');
        mobileCtaDock.setAttribute('inert', '');
      } else {
        clearArrivalDockSuppression();
      }
    };

    const scheduleArrivalDockUpdate = () => {
      if (dockUpdateFrame !== 0) return;
      dockUpdateFrame = window.requestAnimationFrame(updateArrivalDockSuppression);
    };

    window.addEventListener('scroll', scheduleArrivalDockUpdate, { passive: true });
    window.addEventListener('resize', scheduleArrivalDockUpdate, { passive: true });
    document.addEventListener('focusin', scheduleArrivalDockUpdate);
    document.addEventListener('focusout', scheduleArrivalDockUpdate);
    if (typeof compactViewport.addEventListener === 'function') {
      compactViewport.addEventListener('change', scheduleArrivalDockUpdate);
    } else if (typeof compactViewport.addListener === 'function') {
      compactViewport.addListener(scheduleArrivalDockUpdate);
    }
    updateArrivalDockSuppression();
  }

  // Measure booking and contact intent without treating a click or form interaction
  // as a completed booking or submitted enquiry. Destination IDs come from site-config.php.
  const analyticsConfig = window.gjAnalyticsConfig && typeof window.gjAnalyticsConfig === 'object'
    ? window.gjAnalyticsConfig
    : {};
  const analyticsDestinations = Array.isArray(analyticsConfig.destinations)
    ? Array.from(new Set(analyticsConfig.destinations.filter(id => typeof id === 'string' && /^G-[A-Z0-9]+$/i.test(id))))
    : [];
  let bookingDestination = null;
  try {
    if (typeof analyticsConfig.bookingUrl === 'string' && analyticsConfig.bookingUrl) {
      bookingDestination = new URL(analyticsConfig.bookingUrl, window.location.href);
    }
  } catch {
    bookingDestination = null;
  }

  const currentPageContext = () => {
    const route = (window.location.pathname.split('/').filter(Boolean).pop() || 'index.php').toLowerCase();
    if (route === 'index.php') return 'home';
    if (route === 'room.php') return 'rooms';
    if (route === 'roof.php' || route === 'restaurant.php') return 'dining';
    if (route === 'direction.php') return 'arrival';
    if (route === 'contact.php') return 'contact';
    if (route === 'car-rental.php' || route === 'pack.php' || route === 'car-tours.php' || route === 'desert-safari.php' ||
        route === 'camping.php' || route.includes('safari') || route.includes('tour')) return 'experiences';
    if (route.includes('guide') || route.includes('itinerary') || route === 'blog.php') return 'guides';
    return 'site_content';
  };

  const trackIntentEvent = (eventName, parameters) => {
    if (typeof window.gtag !== 'function' || analyticsDestinations.length === 0) return;
    window.gtag('event', eventName, Object.assign({}, parameters, {
      send_to: analyticsDestinations,
      transport_type: 'beacon'
    }));
  };

  const labelForTrackedLink = (anchor, kind) => {
    if (kind === 'call') return 'call';
    if (kind === 'whatsapp') return 'whatsapp';
    const label = (anchor.innerText || anchor.getAttribute('aria-label') || anchor.getAttribute('title') || '')
      .replace(/\s+/g, ' ')
      .trim();
    return (label || kind).slice(0, 80);
  };

  const ctaMetadataForLink = (anchor) => {
    const metadata = {};
    const id = anchor.getAttribute('data-cta-id') || '';
    const location = anchor.getAttribute('data-cta-location') || '';
    if (/^[a-z0-9]+(?:-[a-z0-9]+){0,7}$/.test(id)) metadata.cta_id = id;
    if (/^[a-z0-9]+(?:-[a-z0-9]+){0,7}$/.test(location)) metadata.cta_location = location;
    return metadata;
  };

  // Keep only non-sensitive campaign fields. Never forward arbitrary query parameters or form data.
  const attributionKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'];
  const safeCampaignValue = (value, fallback) => (
    typeof value === 'string' && /^[A-Za-z0-9._-]{1,80}$/.test(value.trim())
      ? value.trim()
      : fallback
  );
  const attributionStorageKey = 'gj_conversion_attribution_v1';
  const attributionForCurrentPage = () => {
    const incoming = new URLSearchParams(window.location.search);
    const route = (window.location.pathname.split('/').filter(Boolean).pop() || 'index.php')
      .replace(/\.php$/i, '')
      .toLowerCase()
      .replace(/[^a-z0-9._-]/g, '-');

    // Keep campaign attribution for this tab's journey, not only the landing URL.
    // Read only the four allowlisted campaign values; never copy arbitrary query data.
    try {
      const stored = JSON.parse(window.sessionStorage.getItem(attributionStorageKey) || 'null');
      if (stored && typeof stored === 'object' && attributionKeys.every(key =>
        typeof stored[key] === 'string' && /^[A-Za-z0-9._-]{1,80}$/.test(stored[key])
      )) {
        return {
          utm_source: stored.utm_source,
          utm_medium: stored.utm_medium,
          utm_campaign: stored.utm_campaign,
          utm_content: stored.utm_content
        };
      }
    } catch {
      // Storage can be unavailable in restricted browser contexts; use page-local values.
    }

    const attribution = {
      utm_source: safeCampaignValue(incoming.get('utm_source'), 'hotel_website'),
      utm_medium: safeCampaignValue(incoming.get('utm_medium'), 'website'),
      utm_campaign: safeCampaignValue(incoming.get('utm_campaign'), 'direct_booking'),
      utm_content: safeCampaignValue(incoming.get('utm_content'), route || 'home')
    };
    const hasTaggedCampaign = attributionKeys.some(key => {
      const value = incoming.get(key);
      return typeof value === 'string' && /^[A-Za-z0-9._-]{1,80}$/.test(value.trim());
    });
    if (hasTaggedCampaign) {
      try {
        window.sessionStorage.setItem(attributionStorageKey, JSON.stringify(attribution));
      } catch {
        // Analytics must not depend on browser storage permission.
      }
    }
    return attribution;
  };
  document.addEventListener('garh:car-quote-ready', event => {
    if (!event.target.matches('[data-car-quote-form]')) return;
    trackIntentEvent('click_whatsapp', Object.assign({
      page_path: window.location.pathname || '/',
      page_context: currentPageContext(),
      cta_id: 'whatsapp-car-quote',
      cta_location: 'car-travel-quote',
      cta_label: 'whatsapp'
    }, attributionForCurrentPage()));
  });

  const isWhatsAppHost = (hostname) => ['wa.me', 'whatsapp.com', 'api.whatsapp.com']
    .includes(String(hostname || '').toLowerCase());
  const whatsappTopicForCurrentPage = () => {
    const route = (window.location.pathname.split('/').filter(Boolean).pop() || 'index.php').toLowerCase();
    const labels = {
      'index.php': 'a stay at Garh Jaisal Haveli',
      'room.php': 'the heritage rooms',
      'roof.php': 'rooftop dining',
      'restaurant.php': "Garh Jaisal's Kitchen",
      'pack.php': 'packages and experiences',
      'desert-safari.php': 'desert experiences',
      'camping.php': 'a desert camp stay',
      'car-rental.php': 'car arrangements',
      'car-tours.php': 'Jaisalmer sightseeing',
      'direction.php': 'arrival directions',
      'contact.php': 'the details on the contact page',
      'blog.php': 'Jaisalmer travel planning',
      'book-rooms-in-jaisalmer.php': 'a stay inside Jaisalmer Fort',
      'best-time-to-visit-jaisalmer.php': 'planning when to visit Jaisalmer',
      'how-to-reach-jaisalmer.php': 'how to reach Jaisalmer and enter the Fort',
      'jaisalmer-desert-safari-packing-list.php': 'packing for a Jaisalmer desert safari',
      'jaisalmer-havelis-guide.php': 'a Jaisalmer havelis and architecture visit',
      'jaisalmer-food-guide.php': 'Rajasthani food and rooftop dining in Jaisalmer',
      'jaisalmer-beyond-the-fort-guide.php': 'heritage places beyond Jaisalmer Fort',
      'jaisalmer-markets-and-crafts-guide.php': 'Jaisalmer markets and local crafts',
      'jaisalmer-fort-guide.php': 'planning a visit to Jaisalmer Fort',
      'desert-safari-guide.php': 'choosing a Jaisalmer desert safari',
      'jaisalmer-2-day-itinerary.php': 'a two-day Jaisalmer itinerary',
      'desert-safari.php': 'Jaisalmer desert safari options',
      'sunset-camel-safari.php': 'the sunset camel safari',
      'cultural-safari.php': 'the cultural desert safari',
      'sleep-under-the-stars.php': 'the Sleep Under the Stars desert stay',
      'swiss-tent-safari.php': 'the Swiss Tent Safari',
      'guided-jaisalmer-tour.php': 'the free guided walk',
      'city-tour.php': 'the guided Fort walk',
      'jaisalmer-3-day-itinerary.php': 'a three-day Jaisalmer itinerary',
      'jaisalmer-honeymoon-guide.php': 'a couples trip to Jaisalmer'
    };
    return labels[route] || 'Garh Jaisal Haveli';
  };
  const prepareOutboundLinks = () => {
    const attribution = attributionForCurrentPage();
    document.querySelectorAll('a[href]').forEach((anchor) => {
      let destination;
      try {
        destination = new URL(anchor.href, window.location.href);
      } catch {
        return;
      }

      if (
        bookingDestination &&
        destination.origin === bookingDestination.origin &&
        destination.pathname === bookingDestination.pathname
      ) {
        const missingAttribution = attributionKeys
          .filter((key) => !destination.searchParams.has(key))
          .map((key) => encodeURIComponent(key) + '=' + encodeURIComponent(attribution[key]));
        if (missingAttribution.length) {
          const originalHref = anchor.getAttribute('href') || anchor.href;
          const hashIndex = originalHref.indexOf('#');
          const hash = hashIndex >= 0 ? originalHref.slice(hashIndex) : '';
          const withoutHash = hashIndex >= 0 ? originalHref.slice(0, hashIndex) : originalHref;
          const separator = !withoutHash.includes('?')
            ? '?'
            : (withoutHash.endsWith('?') || withoutHash.endsWith('&') ? '' : '&');
          anchor.setAttribute('href', withoutHash + separator + missingAttribution.join('&') + hash);
        }
        return;
      }

      if (isWhatsAppHost(destination.hostname) && !destination.searchParams.get('text')) {
        destination.searchParams.set(
          'text',
          "Hello, I'm enquiring about " + whatsappTopicForCurrentPage() +
            '. Please share the current details and availability.'
        );
        anchor.href = destination.toString();
      }
    });
  };
  prepareOutboundLinks();

  document.addEventListener('click', (event) => {
    const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;
    if (!anchor) return;

    let destination;
    try {
      destination = new URL(anchor.href, window.location.href);
    } catch {
      return;
    }

    const eventContext = Object.assign({
      page_path: window.location.pathname || '/',
      page_context: currentPageContext()
    }, attributionForCurrentPage());

    if (
      bookingDestination &&
      destination.origin === bookingDestination.origin &&
      destination.pathname === bookingDestination.pathname
    ) {
      trackIntentEvent('booking_outbound_click', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        cta_label: labelForTrackedLink(anchor, 'booking')
      }));
      return;
    }

    if (destination.protocol === 'tel:') {
      trackIntentEvent('click_to_call', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        cta_label: labelForTrackedLink(anchor, 'call')
      }));
      return;
    }

    if (['wa.me', 'whatsapp.com', 'api.whatsapp.com'].includes(destination.hostname.toLowerCase())) {
      trackIntentEvent('click_whatsapp', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        cta_label: labelForTrackedLink(anchor, 'whatsapp')
      }));
      return;
    }

    if (
      destination.origin === window.location.origin &&
      /\/(?:restaurant|roof)\.php$/i.test(destination.pathname) &&
      destination.hash === '#reserve'
    ) {
      trackIntentEvent('table_enquiry_click', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        cta_label: labelForTrackedLink(anchor, 'enquiry')
      }));
      return;
    }

    if (
      destination.origin === window.location.origin &&
      /\/contact\.php$/i.test(destination.pathname) &&
      (destination.searchParams.get('topic') === 'stay' || destination.searchParams.has('room'))
    ) {
      trackIntentEvent('room_details_enquiry_click', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        cta_label: labelForTrackedLink(anchor, 'enquiry')
      }));
      return;
    }

    if (destination.origin === window.location.origin && /\/custom-itinerary\.php$/i.test(destination.pathname)) {
      const idea = destination.searchParams.get('idea') || '';
      const allowedIdeas = ['golden-city', 'fort-desert', 'romantic', 'family', 'festive', 'western-rajasthan', 'golden-triangle', 'desert-and-lakes', 'jaipur-to-the-thar', 'custom-desert', 'sunrise-walk', 'food-crafts', 'desert-heritage', 'temples-royal', 'nature'];
      const mode = destination.searchParams.get('mode') === 'rajasthan' ? 'rajasthan' : 'jaisalmer';
      trackIntentEvent('itinerary_builder_click', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        itinerary_mode: mode,
        itinerary_idea: allowedIdeas.includes(idea) ? idea : 'custom'
      }));
      return;
    }

    if (destination.origin === window.location.origin && /\/contact\.php$/i.test(destination.pathname)) {
      trackIntentEvent('contact_enquiry_click', Object.assign({}, eventContext, ctaMetadataForLink(anchor), {
        cta_label: labelForTrackedLink(anchor, 'enquiry')
      }));
    }
  }, true);

  const contactForm = document.querySelector('form.contact-form');
  let enquiryStartSent = false;
  if (contactForm) {
    document.addEventListener('focusin', (event) => {
      if (enquiryStartSent || !(event.target instanceof Element)) return;
      if (!event.target.matches('input:not([type="hidden"]), textarea, select')) return;
      if (event.target.closest('form.contact-form') !== contactForm) return;

      const query = new URLSearchParams(window.location.search);
      const requestedTopic = query.get('topic') || '';
      const travelPlanningTopics = [
        'visit-planning', 'desert-packing', 'fort-guide', 'desert-safari',
        'two-day-itinerary', 'three-day-itinerary', 'honeymoon', 'rajasthan-tours',
        'city-tour', 'custom-itinerary', 'heritage-havelis', 'jain-temples',
        'lake-cenotaph-photo', 'kuldhara-landscape', 'natural-history', 'longewala-history'
      ];
      let enquiryContext = 'general';
      const contextParameters = {};
      const experienceContext = contactForm.querySelector('.contact-experience-context');
      const roomContext = contactForm.querySelector('.contact-room-context');

      if (experienceContext) {
        enquiryContext = 'experience';
        const experienceSlug = experienceContext.dataset.experienceSlug || '';
        if (/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(experienceSlug)) {
          contextParameters.experience_slug = experienceSlug;
        }
      } else if (roomContext) {
        enquiryContext = 'room';
        const roomSlug = roomContext.dataset.roomSlug || '';
        if (/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(roomSlug)) {
          contextParameters.room_slug = roomSlug;
        }
      } else if (contactForm.querySelector('.contact-rooms-context')) {
        enquiryContext = 'room_shortlist';
      } else if (contactForm.querySelector('.contact-trip-context')) {
        enquiryContext = 'trip_shortlist';
      } else if (contactForm.querySelector('.contact-topic-context') && ['arrival', 'dining', 'stay', 'travel-trade'].includes(requestedTopic)) {
        enquiryContext = requestedTopic === 'travel-trade' ? 'travel_trade' : requestedTopic;
      } else if (contactForm.querySelector('.contact-topic-context') && travelPlanningTopics.includes(requestedTopic)) {
        enquiryContext = 'travel_planning';
      }

      enquiryStartSent = true;
      trackIntentEvent('enquiry_start', Object.assign({
        page_path: window.location.pathname || '/',
        page_context: 'contact',
        enquiry_context: enquiryContext
      }, contextParameters, attributionForCurrentPage()));
    });
  }

  const restaurantForm = document.querySelector('form.restaurant-form');
  let restaurantEnquiryStartSent = false;
  if (restaurantForm) {
    document.addEventListener('focusin', (event) => {
      if (restaurantEnquiryStartSent || !(event.target instanceof Element)) return;
      if (!event.target.matches('input:not([type="hidden"]), textarea, select')) return;
      if (event.target.closest('form.restaurant-form') !== restaurantForm) return;

      restaurantEnquiryStartSent = true;
      trackIntentEvent('restaurant_enquiry_start', Object.assign({
        page_path: window.location.pathname || '/',
        page_context: 'dining'
      }, attributionForCurrentPage()));
    });

    restaurantForm.addEventListener('submit', () => {
      trackIntentEvent('restaurant_request_attempt', Object.assign({
        page_path: window.location.pathname || '/',
        page_context: 'dining'
      }, attributionForCurrentPage()));
    });

    const firstInvalidRestaurantField = restaurantForm.querySelector('.restaurant-field.has-error [aria-invalid="true"]');
    if (firstInvalidRestaurantField) {
      const recoverRestaurantFieldFocus = () => {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        firstInvalidRestaurantField.scrollIntoView({
          block: 'center',
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
        firstInvalidRestaurantField.focus({ preventScroll: true });
      };

      // The form action returns to #reserve. Wait until the browser has restored
      // the fragment and completed document loading before applying focus recovery.
      if (document.readyState === 'complete') {
        window.requestAnimationFrame(recoverRestaurantFieldFocus);
      } else {
        window.addEventListener('load', () => {
          window.requestAnimationFrame(recoverRestaurantFieldFocus);
        }, { once: true });
      }
    }
  }

  // Curated Gallery: progressively reveal photos after the first six per section.
  // With JavaScript disabled all curated photos remain visible; pagination is enhancement only.
  const gallery = document.querySelector('.gallery-page');
  if (gallery) {
    const filters = Array.from(gallery.querySelectorAll('[data-gallery-filter]'));
    const filterGroup = gallery.querySelector('.gallery-filters');
    const sections = Array.from(gallery.querySelectorAll('[data-gallery-category]'));
    const sectionLinks = Array.from(gallery.querySelectorAll('.gallery-jump a[href^="#"]'));
    const moreButtons = Array.from(gallery.querySelectorAll('[data-gallery-more]'));
    const dialog = gallery.querySelector('.gallery-lightbox');
    const lightboxImage = gallery.querySelector('[data-gallery-lightbox-image]');
    const caption = gallery.querySelector('[data-gallery-lightbox-caption]');
    const positionStatus = gallery.querySelector('[data-gallery-lightbox-position]');
    const previous = gallery.querySelector('[data-gallery-previous]');
    const next = gallery.querySelector('[data-gallery-next]');
    const pageSize = 6;
    const prewarmedImages = new Map();
    let activeImages = [];
    let activeIndex = 0;
    let activeTrigger = null;

    const sectionItems = (section) => Array.from(section.querySelectorAll('.gallery-item'));
    const setVisibleCount = (section, requestedCount) => {
      const items = sectionItems(section);
      const visibleCount = Math.min(Math.max(0, requestedCount), items.length);
      items.forEach((item, index) => {
        item.hidden = index >= visibleCount;
      });
      section.dataset.galleryVisibleCount = String(visibleCount);

      const status = section.querySelector('[data-gallery-count]');
      if (status) {
        status.textContent = 'Showing ' + visibleCount + ' of ' + items.length + ' curated photos.';
      }
      const more = section.querySelector('[data-gallery-more]');
      if (more) {
        const remaining = items.length - visibleCount;
        more.hidden = remaining <= 0;
        more.textContent = remaining > pageSize
          ? 'Show ' + pageSize + ' more photos'
          : 'Show ' + remaining + ' more ' + (remaining === 1 ? 'photo' : 'photos');
      }
    };

    const visibleImages = () => Array.from(gallery.querySelectorAll('[data-gallery-open]'))
      .filter((link) => {
        const section = link.closest('[data-gallery-category]');
        const item = link.closest('.gallery-item');
        return Boolean(section && item && !section.hidden && !item.hidden);
      });

    // Warm only adjacent full-size sources after the visitor explicitly opens the viewer.
    // This keeps the initial gallery load from downloading every original photograph.
    const prewarmImage = (link) => {
      if (!link || !link.href || prewarmedImages.has(link.href)) return;
      const image = new Image();
      image.decoding = 'async';
      prewarmedImages.set(link.href, image);
      image.src = link.href;
      if (typeof image.decode === 'function') image.decode().catch(() => undefined);
    };

    const prewarmNeighbors = () => {
      if (activeImages.length < 2) return;
      prewarmImage(activeImages[(activeIndex + 1) % activeImages.length]);
      prewarmImage(activeImages[(activeIndex - 1 + activeImages.length) % activeImages.length]);
    };

    const applyFilter = (category) => {
      sections.forEach((section) => {
        section.hidden = category !== 'all' && section.dataset.galleryCategory !== category;
        setVisibleCount(section, pageSize);
      });
      sectionLinks.forEach((link) => {
        const target = link.getAttribute('href').slice(1);
        link.hidden = category !== 'all' && target !== category;
      });
      filters.forEach((filter) => {
        filter.setAttribute('aria-pressed', String(filter.dataset.galleryFilter === category));
      });
    };

    filters.forEach((filter) => {
      filter.addEventListener('click', () => {
        applyFilter(filter.dataset.galleryFilter || 'all');
        if (dialog?.open) dialog.close();
      });
    });

    moreButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const section = button.closest('[data-gallery-category]');
        if (!section) return;
        const visibleCount = Number(section.dataset.galleryVisibleCount || pageSize);
        setVisibleCount(section, visibleCount + pageSize);
      });
    });

    const renderLightboxImage = (index) => {
      if (!activeImages.length || !lightboxImage || !caption) return;
      activeIndex = (index + activeImages.length) % activeImages.length;
      const link = activeImages[activeIndex];
      const thumbnail = link.querySelector('img');
      if (!thumbnail) return;
      // The lightbox is a separate, full-size view. Clear the initial image's
      // responsive candidates so they cannot override the newly selected photo.
      lightboxImage.removeAttribute('srcset');
      lightboxImage.removeAttribute('sizes');
      const intrinsicWidth = Number(thumbnail.getAttribute('width'));
      const intrinsicHeight = Number(thumbnail.getAttribute('height'));
      if (intrinsicWidth > 0 && intrinsicHeight > 0) {
        lightboxImage.setAttribute('width', String(intrinsicWidth));
        lightboxImage.setAttribute('height', String(intrinsicHeight));
      } else {
        lightboxImage.removeAttribute('width');
        lightboxImage.removeAttribute('height');
      }
      // A lightbox is an explicit user action; lazy loading can otherwise leave
      // the next/previous photo blank while its caption has already advanced.
      lightboxImage.loading = 'eager';
      lightboxImage.src = link.href;
      lightboxImage.alt = thumbnail.alt;
      caption.textContent = thumbnail.alt;
      if (positionStatus) {
        positionStatus.textContent = 'Photo ' + (activeIndex + 1) + ' of ' + activeImages.length;
      }
      if (previous) previous.disabled = activeImages.length < 2;
      if (next) next.disabled = activeImages.length < 2;
      prewarmNeighbors();
    };

    gallery.querySelectorAll('[data-gallery-open]').forEach((link) => {
      link.addEventListener('click', (event) => {
        if (!dialog || typeof dialog.showModal !== 'function') return;
        event.preventDefault();
        activeImages = visibleImages();
        activeIndex = activeImages.indexOf(link);
        activeTrigger = link;
        renderLightboxImage(activeIndex);
        dialog.showModal();
      });
    });

    previous?.addEventListener('click', () => renderLightboxImage(activeIndex - 1));
    next?.addEventListener('click', () => renderLightboxImage(activeIndex + 1));
    dialog?.addEventListener('keydown', (event) => {
      if (event.altKey || event.ctrlKey || event.metaKey || activeImages.length < 2) return;
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        renderLightboxImage(activeIndex - 1);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        renderLightboxImage(activeIndex + 1);
      }
    });
    gallery.querySelector('[data-gallery-close]')?.addEventListener('click', () => dialog?.close());
    dialog?.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close();
    });
    dialog?.addEventListener('close', () => {
      const triggerSection = activeTrigger?.closest('[data-gallery-category]');
      const triggerItem = activeTrigger?.closest('.gallery-item');
      if (activeTrigger?.isConnected && !triggerSection?.hidden && !triggerItem?.hidden) {
        activeTrigger.focus({ preventScroll: true });
        return;
      }
      const selectedFilter = filters.find((filter) => filter.getAttribute('aria-pressed') === 'true');
      selectedFilter?.focus({ preventScroll: true });
    });

    applyFilter('all');
    if (filterGroup) filterGroup.hidden = false;
  }



  // Rooms: progressively enhance search, filters and side-by-side shortlisting.
  // No room selection is persisted; every booking link still points to the configured booking engine.
  const tripTray = document.querySelector('[data-trip-tray]');
  if (tripTray) {
    const storageKey = 'gj-trip-items-v1';
    const trigger = tripTray.querySelector('[data-trip-toggle]');
    const panel = tripTray.querySelector('[data-trip-panel]');
    const closeButton = tripTray.querySelector('[data-trip-close]');
    const clearButton = tripTray.querySelector('[data-trip-clear]');
    const itemsList = tripTray.querySelector('[data-trip-items]');
    const emptyMessage = tripTray.querySelector('[data-trip-empty]');
    const countBadge = tripTray.querySelector('[data-trip-count]');
    const status = tripTray.querySelector('[data-trip-status]');
    const sendButton = tripTray.querySelector('[data-trip-send]');
    const contactLink = tripTray.querySelector('[data-trip-contact]');
    const tripStartDate = tripTray.querySelector('[data-trip-start-date]');
    const tripEndDate = tripTray.querySelector('[data-trip-end-date]');
    const tripTravellers = tripTray.querySelector('[data-trip-travellers]');
    const preferredTime = tripTray.querySelector('[data-trip-preferred-time]');
    const tripNote = tripTray.querySelector('[data-trip-note]');
    const tripDetailsError = tripTray.querySelector('[data-trip-details-error]');
    const tripDateHint = tripTray.querySelector('[data-trip-date-hint]');
    const overnightTripIds = new Set(['sleep-under-the-stars', 'swiss-tent-safari']);

    const validateTripDetails = () => {
      const startDate = tripStartDate ? tripStartDate.value.trim() : '';
      const endDate = tripEndDate ? tripEndDate.value.trim() : '';
      const travellerValue = tripTravellers ? tripTravellers.value.trim() : '';
      const dateRangeInvalid = Boolean(startDate && endDate && endDate < startDate);
      const travellerCount = Number(travellerValue);
      const travellersInvalid = travellerValue !== '' && (
        !Number.isSafeInteger(travellerCount) || travellerCount < 1
      );
      const errors = [];

      if (dateRangeInvalid) {
        errors.push('Travel end date must be on or after the start date.');
      }
      if (travellersInvalid) {
        errors.push('Enter a whole number of travellers greater than zero, or leave this field blank.');
      }

      if (tripEndDate) {
        if (dateRangeInvalid) tripEndDate.setAttribute('aria-invalid', 'true');
        else tripEndDate.removeAttribute('aria-invalid');
      }
      if (tripTravellers) {
        if (travellersInvalid) tripTravellers.setAttribute('aria-invalid', 'true');
        else tripTravellers.removeAttribute('aria-invalid');
      }
      if (tripDetailsError) {
        tripDetailsError.textContent = errors.join(' ');
        tripDetailsError.hidden = errors.length === 0;
      }
      if (tripDateHint) {
        const sameDay = startDate && startDate === endDate;
        tripDateHint.hidden = !(sameDay && tripItems.some(item => overnightTripIds.has(item.id)));
      }
      return errors.length === 0;
    };


    const validTripItem = (item) => Boolean(
      item &&
      typeof item.id === 'string' && /^[a-z0-9][a-z0-9-]{0,79}$/.test(item.id) &&
      typeof item.title === 'string' && item.title.trim() !== '' && item.title.length <= 140 &&
      typeof item.url === 'string' && /^[a-z0-9-]+\.php(?:#[a-z0-9-]+)?$/i.test(item.url) &&
      (typeof item.group === 'string' || typeof item.group === 'undefined')
    );
    const readTripItems = () => {
      try {
        const stored = JSON.parse(window.sessionStorage.getItem(storageKey) || '[]');
        return Array.isArray(stored) ? stored.filter(validTripItem).slice(0, 12) : [];
      } catch {
        return [];
      }
    };
    let tripItems = readTripItems();

    const persistTripItems = () => {
      try {
        window.sessionStorage.setItem(storageKey, JSON.stringify(tripItems));
      } catch {
        // Keep the current in-memory list usable when session storage is unavailable.
      }
    };

    const setPanelOpen = (open, moveFocus) => {
      panel.hidden = !open;
      trigger.setAttribute('aria-expanded', String(open));
      if (open && moveFocus) closeButton.focus();
      if (!open && moveFocus) trigger.focus();
    };

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape' || panel.hidden) return;
      event.preventDefault();
      setPanelOpen(false, true);
    });

    document.querySelector('[data-header-search]')?.addEventListener('focusin', () => {
      if (!panel.hidden) setPanelOpen(false, false);
    });

    const updateContactHandoff = () => {
      if (!contactLink) return;
      const query = new URLSearchParams();
      tripItems.forEach((item) => query.append('trip[]', item.id));
      contactLink.hidden = tripItems.length === 0;
      contactLink.href = tripItems.length
        ? 'contact.php?' + query.toString()
        : 'contact.php';
    };

    const buildWhatsAppDraft = () => {
      const destination = new URL(sendButton.dataset.whatsappBase);
      const selections = tripItems.map(item => '- ' + item.title).join('\n');
      const startDate = tripStartDate ? tripStartDate.value.trim() : '';
      const endDate = tripEndDate ? tripEndDate.value.trim() : '';
      const travellerValue = tripTravellers ? tripTravellers.value.trim() : '';
      const dateRange = startDate && endDate
        ? startDate + ' to ' + endDate
        : startDate
          ? startDate + ' (end date to be confirmed)'
          : endDate
            ? 'start date to be confirmed, ending ' + endDate
            : 'to be confirmed';
      const travellerCount = travellerValue !== '' && Number.isSafeInteger(Number(travellerValue)) && Number(travellerValue) >= 1
        ? String(Number(travellerValue))
        : 'to be confirmed';
      const message = "Hello, I'd like to plan a Jaisalmer trip with Garh Jaisal Haveli.\n" +
        "Please share current rates, availability and confirmed arrangements for these options:\n" +
        selections + "\nTravel dates: " + dateRange + ".\nNumber of travellers: " + travellerCount +
        ".\nPlease confirm what can be arranged for my dates.";
      const optionalDetails = [
        preferredTime?.value.trim() && 'Preferred service date or time: ' + preferredTime.value.trim(),
        tripNote?.value.trim() && 'Pickup or trip notes: ' + tripNote.value.trim()
      ].filter(Boolean);
      destination.searchParams.set('text', [message, ...optionalDetails].join('\n'));
      return destination.href;
    };

    [tripStartDate, tripEndDate, tripTravellers].forEach((field) => {
      if (field) field.addEventListener('input', validateTripDetails);
    });

    const refreshAddButtons = () => {
      tripTray.querySelectorAll('[data-trip-add]').forEach((buttonElement) => {
        const id = buttonElement.dataset.tripId || '';
        const selected = tripItems.some(item => item.id === id);
        const title = buttonElement.dataset.tripTitle || 'this option';
        if (!buttonElement.dataset.defaultLabel) {
          buttonElement.dataset.defaultLabel = (buttonElement.textContent || 'Add to Trip').trim();
        }
        buttonElement.textContent = selected ? 'Added to Trip' : buttonElement.dataset.defaultLabel;
        buttonElement.setAttribute('aria-pressed', String(selected));
        buttonElement.setAttribute('aria-label', selected
          ? 'Remove ' + title + ' from your Trip'
          : 'Add ' + title + ' to your Trip');
        buttonElement.classList.toggle('is-added', selected);
      });
      document.querySelectorAll('[data-trip-add]').forEach((buttonElement) => {
        const id = buttonElement.dataset.tripId || '';
        const selected = tripItems.some(item => item.id === id);
        const title = buttonElement.dataset.tripTitle || 'this option';
        if (!buttonElement.dataset.defaultLabel) {
          buttonElement.dataset.defaultLabel = (buttonElement.textContent || 'Add to Trip').trim();
        }
        buttonElement.textContent = selected ? 'Added to Trip' : buttonElement.dataset.defaultLabel;
        buttonElement.setAttribute('aria-pressed', String(selected));
        buttonElement.setAttribute('aria-label', selected
          ? 'Remove ' + title + ' from your Trip'
          : 'Add ' + title + ' to your Trip');
        buttonElement.classList.toggle('is-added', selected);
      });
    };

    const renderTripTray = () => {
      const hasItems = tripItems.length > 0;
      trigger.hidden = !hasItems;
      countBadge.textContent = String(tripItems.length);
      clearButton.hidden = !hasItems;
      sendButton.hidden = !hasItems;
      emptyMessage.hidden = hasItems;
      itemsList.replaceChildren();

      tripItems.forEach((item) => {
        const listItem = document.createElement('li');
        listItem.className = 'trip-tray-item';
        const details = document.createElement('a');
        details.href = item.url;
        details.textContent = item.title;
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'trip-tray-remove';
        remove.textContent = 'Remove';
        remove.setAttribute('aria-label', 'Remove ' + item.title + ' from your Trip');
        remove.addEventListener('click', () => {
          tripItems = tripItems.filter(candidate => candidate.id !== item.id);
          persistTripItems();
          status.textContent = item.title + ' removed from your Trip.';
          if (!tripItems.length) setPanelOpen(false, false);
          renderTripTray();
        });
        listItem.append(details, remove);
        itemsList.append(listItem);
      });

      if (!hasItems) {
        setPanelOpen(false, false);
        if (tripStartDate) tripStartDate.value = '';
        if (tripEndDate) tripEndDate.value = '';
        if (tripTravellers) tripTravellers.value = '';
        if (preferredTime) preferredTime.value = '';
        if (tripNote) tripNote.value = '';
      }
      validateTripDetails();
      updateContactHandoff();
      refreshAddButtons();
    };

    document.querySelectorAll('[data-trip-add]').forEach((buttonElement) => {
      buttonElement.addEventListener('click', () => {
        const item = {
          id: buttonElement.dataset.tripId || '',
          title: (buttonElement.dataset.tripTitle || '').trim(),
          url: buttonElement.dataset.tripUrl || '',
          group: buttonElement.dataset.tripGroup || ''
        };
        if (!validTripItem(item)) {
          status.textContent = 'This option could not be added. Open the item page and try again.';
          return;
        }

        const existingIndex = tripItems.findIndex(candidate => candidate.id === item.id);
        if (existingIndex >= 0) {
          tripItems.splice(existingIndex, 1);
          status.textContent = item.title + ' removed from your Trip.';
        } else {
          if (item.group) {
            tripItems = tripItems.filter(candidate => candidate.group !== item.group);
          }
          if (tripItems.length >= 12) {
            status.textContent = 'Your Trip has reached 12 options. Remove one before adding another.';
            return;
          }
          tripItems.push(item);
          status.textContent = item.title + ' added to your Trip.';
          trackIntentEvent('add_to_trip', {
            page_path: window.location.pathname || '/',
            page_context: currentPageContext(),
            item_id: item.id,
            item_name: item.title
          });
        }
        persistTripItems();
        renderTripTray();
      });
    });

    document.addEventListener('gj:trip-add-item', (event) => {
      const requestedItem = event.detail && event.detail.item;
      if (!validTripItem(requestedItem)) {
        event.preventDefault();
        status.textContent = 'These room options could not be added to your Trip. Return to the comparison and try again.';
        return;
      }

      const item = {
        id: requestedItem.id,
        title: requestedItem.title.trim(),
        url: requestedItem.url,
        group: requestedItem.group || ''
      };
      const remainingItems = item.group
        ? tripItems.filter((candidate) => candidate.group !== item.group)
        : tripItems.filter((candidate) => candidate.id !== item.id);
      if (remainingItems.length >= 12) {
        event.preventDefault();
        status.textContent = 'Your Trip has reached 12 options. Remove one before adding another.';
        return;
      }

      const replacedStayChoice = item.group === 'stay' && tripItems.some((candidate) => candidate.group === 'stay');
      tripItems = remainingItems.concat(item);
      persistTripItems();
      renderTripTray();
      setPanelOpen(true, false);
      status.textContent = replacedStayChoice
        ? 'Room options added to your Trip. Your previous stay choice was replaced; all other Trip selections were kept.'
        : 'Room options added to your Trip; all other Trip selections were kept.';
      trackIntentEvent('add_to_trip', {
        page_path: window.location.pathname || '/',
        page_context: currentPageContext(),
        item_id: item.id,
        item_name: item.title
      });
    });

    trigger.addEventListener('click', () => {
      const open = panel.hidden;
      setPanelOpen(open, open);
      if (open) {
        trackIntentEvent('trip_open', {
          page_path: window.location.pathname || '/',
          page_context: currentPageContext(),
          item_count: tripItems.length
        });
      }
    });
    closeButton.addEventListener('click', () => setPanelOpen(false, true));
    clearButton.addEventListener('click', () => {
      tripItems = [];
      persistTripItems();
      status.textContent = 'Your Trip shortlist has been cleared.';
      setPanelOpen(false, false);
      renderTripTray();
    });
    sendButton.addEventListener('click', () => {
      if (!tripItems.length) return;
      if (!validateTripDetails()) {
        if (tripEndDate && tripEndDate.getAttribute('aria-invalid') === 'true') {
          tripEndDate.focus();
        } else if (tripTravellers && tripTravellers.getAttribute('aria-invalid') === 'true') {
          tripTravellers.focus();
        }
        return;
      }
      try {
        window.open(buildWhatsAppDraft(), '_blank', 'noopener,noreferrer');
      } catch {
        status.textContent = 'WhatsApp is unavailable. Continue to the contact form to send your shortlist.';
        return;
      }
      trackIntentEvent('trip_send_intent', {
        page_path: window.location.pathname || '/',
        page_context: currentPageContext(),
        item_count: tripItems.length
      });
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !panel.hidden) {
        setPanelOpen(false, true);
        event.preventDefault();
        event.stopImmediatePropagation();
      }
    });

    renderTripTray();
  }

  // Restrained editorial reveals are progressive enhancement: the page stays visible.
  const storyTargets = Array.from(
    document.querySelectorAll('main.thar-sunset-story [data-story-reveal]')
  );
  const prefersReducedMotion = typeof window.matchMedia === 'function' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (storyTargets.length && !prefersReducedMotion && 'IntersectionObserver' in window) {
    const storyObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('story-is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -28px 0px' });
    storyTargets.forEach((target) => storyObserver.observe(target));
  }

  const button = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.main-nav');
  if (!button || !nav) return;

  const desktopNav = window.matchMedia('(min-width: 1081px)');
  const disclosures = [...nav.querySelectorAll('[data-nav-disclosure]')].map(item => {
    const toggle = item.querySelector('.nav-sub-toggle');
    const setOpen = open => {
      item.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    };

    item.classList.add('is-enhanced');
    toggle.addEventListener('click', () => setOpen(!item.classList.contains('is-open')));
    item.addEventListener('pointerenter', event => {
      if (desktopNav.matches && event.pointerType === 'mouse') setOpen(true);
    });
    item.addEventListener('pointerleave', () => {
      if (desktopNav.matches && !item.contains(document.activeElement)) setOpen(false);
    });
    item.addEventListener('focusout', event => {
      if (!item.contains(event.relatedTarget)) setOpen(false);
    });
    return { item, toggle, setOpen };
  });

  const setMenu = (open) => {
    if (!open) disclosures.forEach(({ setOpen }) => setOpen(false));
    nav.classList.toggle('is-open', open);
    button.setAttribute('aria-expanded', String(open));
    button.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
  };

  button.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
  document.querySelector('[data-header-search]')?.addEventListener('focusin', () => setMenu(false));
  nav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenu(false));
  });
  document.addEventListener('keydown', event => {
    if (event.defaultPrevented || event.key !== 'Escape') return;
    const open = disclosures.find(({ item }) => item.classList.contains('is-open'));
    if (open) {
      open.setOpen(false);
      if (open.item.contains(document.activeElement)) open.toggle.focus();
    } else if (nav.classList.contains('is-open')) {
      setMenu(false);
      button.focus();
    } else {
      return;
    }
    event.preventDefault();
  });
  document.addEventListener('click', event => {
    if (!nav.contains(event.target) && !button.contains(event.target)) setMenu(false);
  });

  // Journal discovery is progressive enhancement: public links stay visible
  // when JavaScript is unavailable.
  const journalSearchForm = document.querySelector('[data-journal-search-form]');
  const journalSearchInput = document.querySelector('[data-journal-search-input]');
  const journalTopicFilter = document.querySelector('[data-journal-topic-filter]');
  const journalClearButton = document.querySelector('[data-journal-clear]');
  const journalResults = document.querySelector('[data-journal-results]');
  const journalEmptyState = document.querySelector('[data-journal-empty]');
  const journalGrid = document.querySelector('[data-journal-grid]');
  const journalCards = journalGrid ? Array.from(journalGrid.querySelectorAll('[data-journal-card]')) : [];

  if (journalSearchForm && journalSearchInput && journalTopicFilter &&
      journalClearButton && journalResults && journalEmptyState && journalGrid && journalCards.length) {
    const normalizeJournalText = (value) => String(value || '')
      .normalize('NFKC')
      .toLowerCase()
      .replace(/\s+/g, ' ')
      .trim();

    const updateJournalResults = () => {
      const query = normalizeJournalText(journalSearchInput.value);
      const topic = journalTopicFilter.value;
      const hasActiveFilter = Boolean(query) || topic !== 'all';
      let visibleCount = 0;

      journalCards.forEach((card) => {
        const matchesText = !query || normalizeJournalText(card.textContent).includes(query);
        const matchesTopic = topic === 'all' || card.dataset.journalTopic === topic;
        const visible = matchesText && matchesTopic;
        card.hidden = !visible;
        if (visible) visibleCount += 1;
      });

      journalResults.textContent = hasActiveFilter
        ? 'Showing ' + visibleCount + ' of ' + journalCards.length + ' results.'
        : 'Showing all ' + journalCards.length + ' results.';
      journalResults.hidden = false;
      journalClearButton.hidden = !hasActiveFilter;
      journalEmptyState.hidden = visibleCount !== 0;
    };

    const resetJournalFilters = () => {
      journalSearchInput.value = '';
      journalTopicFilter.value = 'all';
      updateJournalResults();
    };

    journalSearchInput.addEventListener('input', updateJournalResults);
    journalTopicFilter.addEventListener('change', updateJournalResults);
    journalSearchForm.addEventListener('submit', (event) => {
      event.preventDefault();
      updateJournalResults();
    });
    journalClearButton.addEventListener('click', () => {
      resetJournalFilters();
      journalSearchInput.focus();
    });

    // Topic links remain stable URL fragments rather than a second filter UI.
    // Clear active filters before following a fragment to keep the target visible.
    const journalTopicIndex = document.querySelector('.journal-topic-index');
    if (journalTopicIndex) {
      journalTopicIndex.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', resetJournalFilters);
      });
    }

    journalSearchForm.hidden = false;
    updateJournalResults();
  }

});

document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('[data-header-search]');
  if (!form || typeof window.fetch !== 'function' || typeof window.AbortController !== 'function') return;
  const input = form.querySelector('input[type=search]');
  const panel = form.querySelector('.header-search-panel');
  const status = form.querySelector('[data-search-status]');
  const results = form.querySelector('[data-search-results]');
  const popular = form.querySelector('[data-search-popular]');
  const fallback = form.querySelector('[data-search-fallback]');
  const endpoint = new URL(form.action);
  endpoint.searchParams.set('format', 'json');
  let timer;
  let request;
  let revision = 0;
  let composing = false;

  const resetPending = () => {
    clearTimeout(timer);
    if (request) request.abort();
    revision += 1;
  };
  const close = () => {
    resetPending();
    panel.hidden = true;
  };
  const requestResults = (delay = 160) => {
    resetPending();
    results.replaceChildren();
    results.hidden = true;
    fallback.hidden = true;
    const query = input.value.trim();
    panel.hidden = false;
    popular.hidden = !!query;
    status.textContent = query ? 'Searching…' : 'Popular destinations';
    if (!query) return;
    const current = revision;

    timer = setTimeout(async () => {
      request = new AbortController();
      try {
        const response = await window.fetch(endpoint, {
          method: 'POST',
          body: new URLSearchParams({ q: query }),
          referrerPolicy: 'no-referrer',
          signal: request.signal,
        });
        if (!response.ok) throw new Error('Search unavailable');
        const data = await response.json();
        if (current !== revision) return;
        let count = 0;
        for (const result of data.results.slice(0, 6)) {
          if (!/^[a-z0-9-]+\.php(?:#[a-z0-9-]+)?$/i.test(result.href)) continue;
          const item = document.createElement('li');
          const link = document.createElement('a');
          const title = document.createElement('span');
          const description = document.createElement('small');
          const language = ['ja', 'ko', 'th'].includes(result.language) ? result.language : 'en';
          link.href = result.href;
          link.lang = language;
          link.hreflang = language;
          title.textContent = result.title;
          description.textContent = result.description;
          link.append(title, description);
          item.append(link);
          results.append(item);
          count += 1;
        }
        results.hidden = !count;
        popular.hidden = !!count;
        status.textContent = count ? count + (count === 1 ? ' result' : ' results') : 'No matches. Try a shorter search or browse these pages.';
      } catch (error) {
        if (current !== revision || error.name === 'AbortError') return;
        popular.hidden = false;
        fallback.hidden = false;
        status.textContent = 'Quick search is unavailable. Try the full search or browse these pages.';
      }
    }, delay);
  };
  input.addEventListener('focus', () => {
    if (panel.hidden && !composing) requestResults();
  });
  input.addEventListener('click', () => {
    if (panel.hidden && !composing) requestResults();
  });
  input.addEventListener('compositionstart', () => {
    composing = true;
    resetPending();
    panel.hidden = true;
  });
  input.addEventListener('compositionend', () => {
    composing = false;
    requestResults();
  });
  input.addEventListener('input', event => {
    if (!composing && !event.isComposing) requestResults();
  });
  form.addEventListener('submit', event => {
    event.preventDefault();
    if (!composing) requestResults(0);
  });
  fallback.addEventListener('click', () => HTMLFormElement.prototype.submit.call(form));
  form.addEventListener('keydown', event => {
    if (event.isComposing || composing || event.keyCode === 229) return;
    if (event.key === 'Escape' && !panel.hidden) {
      event.preventDefault();
      event.stopPropagation();
      input.focus();
      close();
      return;
    }
    if (panel.hidden || !['ArrowDown', 'ArrowUp'].includes(event.key)) return;
    const links = [...panel.querySelectorAll('a')].filter(link => !link.closest('[hidden]'));
    if (!links.length) return;
    const index = links.indexOf(document.activeElement);
    if (document.activeElement !== input && index === -1) return;
    event.preventDefault();
    if (event.key === 'ArrowUp' && index === 0) input.focus();
    else if (event.key === 'ArrowUp' && index === -1) links[links.length - 1].focus();
    else links[Math.min(links.length - 1, Math.max(0, index + (event.key === 'ArrowDown' ? 1 : -1)))].focus();
  });
  form.addEventListener('focusout', event => {
    if (!form.contains(event.relatedTarget)) close();
  });
  document.addEventListener('pointerdown', event => {
    if (!form.contains(event.target)) close();
  });
  panel.addEventListener('click', event => {
    if (event.target.closest('a')) close();
  });
});
