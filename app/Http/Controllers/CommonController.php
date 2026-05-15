<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Page;
use App\Models\Slider;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Speaker;
use App\Models\Sponsor;
use App\Models\Brochure;
use App\Models\Platform;
use App\Models\Exhibitor;
use App\Models\Floorplan;
use App\Models\PostEvent;
use App\Models\EventModel;
use App\Models\VenueDetail;
use App\Models\Registration;
use App\Models\SeminarTopic;
use App\Models\EventDirectory;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Models\Accommodation;
use App\Models\OfficeAddress;
use App\Models\ExhibitorManual;
use App\Models\SubscribeManage;
use App\Models\PartnerAndAssociate;
use App\Models\VideoGallery;
use App\Models\SeminarRegistration;
use App\Models\ForeignRegistration;
use Illuminate\Support\Facades\Storage;
use App\Mail\ForeignGuestWelcomeMail;
use Illuminate\Support\Facades\Mail;

class CommonController extends Controller
{
    public function home()
    {
        $sliders = Slider::where('category', 'homeSlider')->get();
        // $videos = VideoGallery::orderBy('created_at', 'desc')->take(2)->get();
        $videos = VideoGallery::latest()->take(2)->get();
        $associatedEvents = Slider::where('category', 'international-associated-events')->orderBy('id', 'desc')->get();

        $page = Page::where('name', 'home')->first();
        $content = $page ? $page->content : [];

        $principalSponsors = Sponsor::where('category', 'principal')->with(['media'])->orderBy('created_at', 'desc')->take(1)->get();
        $platinumSponsors = Sponsor::where('category', 'platinum')->with(['media'])->orderBy('created_at', 'desc')->get();
        $goldSponsors = Sponsor::where('category', 'gold')->with(['media'])->orderBy('created_at', 'desc')->take(4)->get();
        $sponsors = [
            'principal' => $principalSponsors,
            'platinum' => $platinumSponsors,
            'gold' => $goldSponsors,
        ];

        $exhibitorsLocals = Exhibitor::where('category', 'local')->get();
        $partnersAssociates = Exhibitor::where('category', 'partners_associates')->get();
        $exhibitorsInternationals = Exhibitor::where('category', 'international')->get();

        $categories = [
            'associatePartners',
            'internationalEventPartner',
            'supportPartners',
            'knowledgePartners',
            'strategicPartner',
            'officialMagazine',
            'mediaPartners',
            'hospitalityPartners',
            'foodPartner',
        ];
        $partners = [];
        foreach ($categories as $category) {
            $partners[$category] = PartnerAndAssociate::where('category', $category)
                ->with('media')
                ->orderBy('created_at', 'desc')
                ->get();
        }
        $messages = Message::with(['media'])->orderBy('created_at', 'desc')->get();


        return view('frontend.home.index', compact('sliders', 'content', 'sponsors', 'associatedEvents', 'exhibitorsLocals', 'exhibitorsInternationals', 'videos', 'partners', 'partnersAssociates', 'messages'));
    }

    public function storSubscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribe_manage,email'
        ]);

        SubscribeManage::create([
            'email' => $request->email
        ]);

        return redirect()->back();
    }

    public function localExhibitors()
    {
        $exhibitors = Exhibitor::where('category', 'local')->get();
        return view('frontend.exhibitors.local', compact('exhibitors'));
    }

    public function internationalExhibitors()
    {
        $exhibitors = Exhibitor::where('category', 'international')->get();
        return view('frontend.exhibitors.international', compact('exhibitors'));
    }
    
    public function freightForwarding()
    {
        return view('frontend.exhibitors.freight-forwarding');
    }
    
    public function boothDesignLogistics()
    {
        return view('frontend.exhibitors.booth-design-logistics');
    }

    public function floorPlan(Request $request)
    {
        if (empty($request->slug)) {
            return redirect('/');
        }

        $floorplan = Floorplan::where('slug', $request->slug)->first();
        if (!$floorplan) {
            abort(404);
        }
        return view('frontend.floorplan.index', compact('floorplan'));
    }

    public function floorPlanShowPdf($id)
    {
        if (empty($id)) {
            return redirect('/');
        }
        $floorplan = Floorplan::findOrFail($id);
        $filePath = Storage::disk('public')->path($floorplan->floorplan_pdf);

        return response()->file($filePath);
    }

    public function brochure(Request $request)
    {
        $brochure = Brochure::where('category', 'brochure')->first();
        if (!$brochure) {
            abort(404);
        }

        $sliders = Slider::where('category', 'brochure')->get();

        return view('frontend.brochure.index', compact('brochure', 'sliders'));
    }

    public function brochureShowPdf($id)
    {
        if (empty($id)) {
            return redirect('/');
        }

        $brochure = Brochure::findOrFail($id);
        $filePath = Storage::disk('public')->path($brochure->brochure_pdf);

        return response()->file($filePath);
    }

    public function exhibitorManual(Request $request)
    {
        $exhibitorManual = ExhibitorManual::first();
        if (!$exhibitorManual) {
            abort(404);
        }

        return view('frontend.exhibitorManual.index', compact('exhibitorManual'));
    }

    public function exhibitorManualShowPdf($id)
    {
        if (empty($id)) {
            return redirect('/');
        }

        $exhibitorManual = ExhibitorManual::findOrFail($id);
        $filePath = Storage::disk('public')->path($exhibitorManual->ex_manual_pdf);

        return response()->file($filePath);
    }
    
    // public function eventDirectory(Request $request)
    // {
    //     $eventDirectory = EventDirectory::where('category', 'event-directory')->first();
    //     if (!$eventDirectory) {
    //         abort(404);
    //     }

    //     $sliders = Slider::where('category', 'event-directory')->get();

    //     return view('frontend.eventDirectory.index', compact('eventDirectory','sliders'));
    // }
    public function eventDirectory(Request $request)
    {
        $eventDirectory = EventDirectory::where('category', 'event-directory')
            ->orderBy('event_year', 'desc')
            ->first();

        if (!$eventDirectory) {
            abort(404);
        }

        return view('frontend.eventDirectory.index', compact('eventDirectory'));
    }

    public function eventDirectoryYear($year)
    {
        $eventDirectory = EventDirectory::where('category', 'event-directory')
            ->where('event_year', $year)
            ->first();

        if (!$eventDirectory) {
            abort(404);
        }

        return view('frontend.eventDirectory.index', compact('eventDirectory'));
    }

    public function eventDirectoryShowPdf($id)
    {
        if (empty($id)) {
            return redirect('/');
        }

        $eventDirectory = EventDirectory::findOrFail($id);
        $filePath = Storage::disk('public')->path($eventDirectory->event_pdf);

        return response()->file($filePath);
    }

    public function eventPages(Request $request)
    {
        if (empty($request->slug)) {
            return redirect('/');
        }

        $events = EventModel::where('slug', $request->slug)->first();
        if (!$events) {
            abort(404);
        }

        return view('frontend.event.index', compact('events'));
    }

    public function partnersAndAssociates(Request $request)
    {
        $associatePartners = PartnerAndAssociate::where('category', 'associatePartners')->with(['media'])->orderBy('created_at', 'desc')->get();
        $internationalEventPartner = PartnerAndAssociate::where('category', 'internationalEventPartner')->with(['media'])->orderBy('created_at', 'desc')->get();
        $supportPartners = PartnerAndAssociate::where('category', 'supportPartners')->with(['media'])->orderBy('created_at', 'desc')->get();
        $knowledgePartners = PartnerAndAssociate::where('category', 'knowledgePartners')->with(['media'])->orderBy('created_at', 'desc')->get();
        $strategicPartner = PartnerAndAssociate::where('category', 'strategicPartner')->with(['media'])->orderBy('created_at', 'desc')->get();
        $officialMagazine = PartnerAndAssociate::where('category', 'officialMagazine')->with(['media'])->orderBy('created_at', 'desc')->get();
        $mediaPartners = PartnerAndAssociate::where('category', 'mediaPartners')->with(['media'])->orderBy('created_at', 'desc')->get();
        $hospitalityPartners = PartnerAndAssociate::where('category', 'hospitalityPartners')->with(['media'])->orderBy('created_at', 'desc')->get();
        $foodPartner = PartnerAndAssociate::where('category', 'foodPartner')->with(['media'])->orderBy('created_at', 'desc')->get();

        $partners = compact(
            'associatePartners',
            'internationalEventPartner',
            'supportPartners',
            'knowledgePartners',
            'strategicPartner',
            'officialMagazine',
            'mediaPartners',
            'hospitalityPartners',
            'foodPartner'
        );

        return view('frontend.event.partners', $partners);
    }

    public function postEvent(Request $request)
    {
        $year = $request->slug;

        if (empty($year)) {
            return redirect('/');
        }

        $post = PostEvent::where('event_year', $year)->with(['media'])->first();

        if (!$post) {
            return redirect('/');
        }

        return view('frontend.event.postEvent', compact('post'));
    }

    public function postEventShowPdf(Request $request)
    {
        $postEvent = PostEvent::findOrFail($request->id);
        $filePath = Storage::disk('public')->path($postEvent->postevent_pdf);

        return response()->file($filePath);
    }

    public function venueDetails(Request $request)
    {
        $venue = VenueDetail::first();

        if (!$venue) {
            return redirect('/');
        }

        return view('frontend.venue.index', compact('venue'));
    }

    public function news(Request $request)
    {
        if (empty($request->type)) {
            return redirect('/');
        }

        $news = News::where('category', $request->type)->get();

        if (!$news) {
            return redirect('/');
        }

        return view('frontend.news.index', compact('news'));
    }

    // public function galleryYear(Request $request)
    // {
    //     $year = $request->year;

    //     if (empty($year)) {
    //         return redirect('/');
    //     }

    //     $gallery = Gallery::where('event_year', $year)->with(['media'])->first();

    //     if (!$gallery) {
    //         return redirect('/');
    //     }

    //     $mediaItems = $gallery->media()->paginate(15);

    //     return view('frontend.gallery.index', compact('gallery', 'mediaItems'));
    // }
    public function galleryYear(Request $request)
    {
        $year = $request->year;

        if (empty($year)) {
            return redirect('/');
        }

        $gallery = Gallery::years()
            ->where('event_year', $year)
            ->with('children.media')
            ->first();

        if (! $gallery) {
            return redirect('/');
        }

        // $subcategories = $gallery->children ?? collect();
        $subcategories = ($gallery->children ?? collect())
            ->sortBy('is_order')
            ->values();

        // $subcategories = $gallery->subcategories;

        return view('frontend.gallery.index', compact('gallery', 'subcategories'));
    }

    public function gallerySubcategory(Request $request)
    {
        $year = $request->year;
        $slug = $request->slug;

        if (empty($year) || empty($slug)) {
            return redirect('/');
        }

        $gallery = Gallery::subcategories()
            ->where('slug', $slug)
            ->where('event_year', $year)
            ->whereHas('parent', function ($query) use ($year) {
                $query->where('event_year', $year)->whereNull('parent_id');
            })
            ->with('parent')
            ->first();

        if (! $gallery) {
            return redirect('/');
        }

        $mediaItems = $gallery->media()
            ->where('collection_name', 'image')
            ->paginate(15);

        return view('frontend.gallery.show', compact('gallery', 'mediaItems'));
    }

    public function contact()
    {
        $contact = Platform::first();
        $addresses = OfficeAddress::get();

        return view('frontend.contact.index', compact('contact', 'addresses'));
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:255|email',
            'subject' => 'required|string|max:15',
            'message' => 'required|string',
            'company' => 'required|string'
        ]);

        try {
            Contact::create($request->all());
            return back()->with('success', 'Successfully send Your Message');
        } catch (\Exception $exception) {
            // return $exception->getMessage();
            return back()->with('failed', $exception->getMessage());
        }
    }

    public function seminarTopic()
    {
        $title = "Seminar Topic";
        $seminarTopics = SeminarTopic::oldest()->get();
        return view('frontend.seminar.topic', compact('title', 'seminarTopics'));
    }

    public function seminarSpeakers()
    {
        $title = "Seminar Guest and Speakers";
        $speakers = Speaker::get();
        return view('frontend.seminar.speakers', compact('title', 'speakers'));
    }

    // public function accommodation()
    // {
    //     $title = "Accommodation";
    //     $accommodations = Accommodation::get();
    //     return view('frontend.accommodation.index', compact('title', 'accommodations'));
    // }
    
    public function accommodation()
    {
        $title = "Accommodation";
    
        $accommodations = Accommodation::where('category', 'accommodation')->get();
        $hospitalities  = Accommodation::where('category', 'hospitality')->get();
    
        return view('frontend.accommodation.index', compact('title', 'accommodations', 'hospitalities'));
    }


    public function videos()
    {
        $title = "Videos";
        $videos = VideoGallery::paginate(10);
        return view('frontend.videos.index', compact('title', 'videos'));
    }

    public function cm($title)
    {
        $message = Message::where('title', $title)->with(['media'])->first();
        return view('frontend.home.cm', compact('message'));
    }

    public function registration()
    {
        return view('frontend.registration.old');
    }
    
    // public function registrationSeminar(Request $request)
    // {
    //     // dd("hell");
    //     $selectedTopic = $request->query('topic');
    //      $seminarTopics = SeminarTopic::all();
    //     return view('frontend.registration.index', compact('selectedTopic','seminarTopics'));
    // }
    public function registrationSeminar(Request $request)
{
    $selectedTopic = SeminarTopic::where('title', $request->query('topic'))->first();
    return view('frontend.registration.index', compact('selectedTopic'));
}

    public function registrationForeignGuest(Request $request)
{
    return view('frontend.registration.foreign');
}


    // public function registrationStore(Request $request)
    // {

    //     $validate = $request->validate([
    //         'name'         => 'required|string|max:255',
    //         'phone'        => 'required|string|max:20',
    //         'country_code' => 'required|string|max:10',
    //         'email'        => 'required|email|max:255|unique:registrations,email',
    //         'profession'   => 'required|string|in:business,service,others',
    //         'company'      => 'required_if:profession,business,service|string|max:255|nullable',
    //         'address'      => 'required_if:profession,business,service|string|max:255|nullable',
    //         'country'      => 'required|string|max:255',
    //     ]);

    //     // Concatenate country code with phone
    //     $validate['phone'] = $validate['country_code'] . $validate['phone'];

    //     // Remove country_code as it's now part of phone
    //     unset($validate['country_code']);

    //     // Registration::create($validate);
    //     Registration::create($validate);

    //     return redirect()->back()->with('message', 'Your registration has been completed.');
    // }
    
    public function registrationStore(Request $request)
    {
        $messages = [
            'name.required' => 'Name is required!',
            'email.required' => 'Email field cannot be empty.',
            'email.unique' => 'This email is already registered.',
            'profession.in' => 'Profession must be one of: business, service, others.',
            'company.required_if' => 'Company name is required for business or service profession.',
            'address.required_if' => 'Address is required for business or service profession.',
        ];


        $validate = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:registrations,email',
            'profession'   => 'required|string',
            'phone'        => 'required|string',
            'company'      => 'required|string|max:255|nullable',
            'address'      => 'required|string|max:255|nullable',
            'country'      => 'required|string|max:255',
        ] ,$messages);

        // Concatenate country code with phone
        // $validate['phone'] = $validate['country_code'] . $validate['phone'];

        // Remove country_code as it's now part of phone
        // unset($validate['country_code']);

        // Registration::create($validate);
        Registration::create($validate);

        return redirect()->back()->with('message', 'Your registration has been completed.');
    }
    

    public function registrationSeminarStore(Request $request)
    {
        $messages = [
            'seminar_topic_id.required' => 'Please select a seminar topic.',
            'name.required' => 'Name is required!',
            'email.required' => 'Email field cannot be empty.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone number is required.',
            'profession.required' => 'Profession is required.'
        ];
    
        $validate = $request->validate([
            'seminar_topic_id' => 'required|exists:seminar_topics,id',
            'name'             => 'required|string|max:255',
            // 'country'          => 'required|string|max:100',
            // 'country_code'     => 'required|string|max:10',
            'phone'            => 'required|string|max:20|unique:seminar_registrations,phone',
            'email'            => 'required|email|max:255|unique:seminar_registrations,email',
            'profession'       => 'required|string|max:255',
            'address'          => 'nullable|string|max:255',
            'company_name'     => 'nullable|string|max:255',
        ], $messages);
    
        // ✅ Combine country code with phone number
        // $validate['phone'] = $validate['country_code'] . $validate['phone'];
    
        // Remove country_code before saving (if you don't want to store separately)
        // unset($validate['country_code']);
    
        // ✅ Store in database
        SeminarRegistration::create($validate);
    
        return redirect()->back()->with('message', 'Your seminar registration is successful. If you are eligible for participation, you will receive a confirmation message.');
    }
    
    public function registrationStoreForeign(Request $request)
    {
        $messages = [
            'name.required' => 'Name is required!',
            'email.required' => 'Email field cannot be empty.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone number is required.',
            'company_name.required' => 'Company name is required.'
        ];
    
        $validate = $request->validate([
            'name'             => 'required|string|max:255',
            'country'          => 'nullable|string|max:100',
            // 'country_code'     => 'required|string|max:10',
            'phone'            => 'required|string|max:20|unique:seminar_registrations,phone',
            'email'            => 'required|email|max:255|unique:seminar_registrations,email',
            'company_name'     => 'nullable|string|max:255',
        ], $messages);
    
        // ✅ Store in database
        $guest = ForeignRegistration::create($validate);
        
        Mail::to($guest->email)->send(new ForeignGuestWelcomeMail($guest));
    
        return redirect()->back()->with('message', 'Your registration is successful.');
    }
    

    public function findById($id, $data, $type)
    {
        foreach ($data as $item) {
            if ($item[$type] === $id) {
                return $item;
            }
        }
        return null;
    }
}
