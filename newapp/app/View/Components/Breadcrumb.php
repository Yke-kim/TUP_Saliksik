<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\{
    Request,
    Route,
    Auth
};

use App\Models\Research;

class Breadcrumb extends Component
{
    public $items;
    public $modelTitle;

    /**
     * Create a new component instance.
     *
     * @param  array|null  $items
     * @param  string|null $modelTitle
     */
    public function __construct($items = null, $modelTitle = null)
    {
        $this->modelTitle = $modelTitle;

        if ($items && is_array($items)) {
            $this->items = $items;
        } else {
            $this->items = $this->buildFromRouteOrSegments();
        }

        if (!empty($this->items)) {
            $last = count($this->items) - 1;
            $this->items[$last]['url'] = $this->items[$last]['url'] ?? null;
        }
    }

    /**
     * Build breadcrumb using a route map (preferred) or fallback to URL segments.
     *
     * @return array
     */
    protected function buildFromRouteOrSegments()
    {
        $routeName = Route::currentRouteName();
        $user = Auth::user();

        // ---- static mapping for named routes (customize labels/parents here) ----
        $routeMap = [
            // Guest
            'home' => [
                ['label' => 'Home', 'url' => route('home')],
            ],
            'about' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'About TUP Saliksik', 'url' => null],
            ],
            'help-and-info' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Help & Info', 'url' => null],
            ],
            'login' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Login / Register', 'url' => null],
            ],
            'register' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Register', 'url' => null],
            ],
            'verification.notice' => [
                ['label' => 'Verify Email', 'url' => null],
            ],

            'verification.verified' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Email Verified', 'url' => null],
            ],
            
            'researchers.index' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Researchers', 'url' => null],
            ],
            'researcher.account.view' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Researchers', 'url' => route('researchers.index')],
                ['label' => 'Researcher Profile', 'url' => null],
            ],

            'research.ongoing' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Ongoing Research', 'url' => null],
            ],
            'research.completed' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Completed Research', 'url' => null],
            ],
            'research.all' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'All Research', 'url' => null],
            ],
            
            // Faculty (tabs)
            'faculty-dashboard' => [
                ['label' => 'Home', 'url' => null],
            ],
            'about-tab' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'About TUP Saliksik', 'url' => null],
            ],
            'proposal-tab' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
            ],
            'proposal.templates'  => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => 'Proposal Templates', 'url' => null],
            ],
            'proposal-pages.submit-proposal' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => 'Proposal Templates', 'url' => route('proposal.templates')],
                ['label' => 'Submit Proposal', 'url' => null],
            ],
            'proposal.submissions' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => 'Submissions', 'url' => null],
            ],
            'proposal.revisions' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => 'For Revision', 'url' => null],
            ],
            'faculty.list.research' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Research', 'url' => null],
            ],
            'faculty.view.research' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Research', 'url' => route('faculty.list.research')],
                ['label' => 'View Research', 'url' => null],
            ],
            'list.of.drafts' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => 'Drafts', 'url' => null],
            ],
            'edit.draft' => [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => 'Edit Draft', 'url' => null],
            ],

            // Coordinator
            'coordinator-dashboard' => [
                ['label' => 'Coordinator Dashboard', 'url' => null],
            ],
            'coordinator.list.research' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Research', 'url' => null],
            ],
            'coordinator.view.research' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Research', 'url' => route('coordinator.list.research')],
                ['label' => 'View Research', 'url' => null],
            ],
            'coordinator-reports' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Reports', 'url' => null],
            ],
            'list.pending.proposals' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Pending Proposals', 'url' => null],
            ],
            'c.pending.proposals' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Pending Proposals', 'url' => null],
            ],
            'coordinator.users.management' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Faculty Account Management', 'url' => null],
            ],
            'coordinator.view.user.account' => [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Faculty Account Management', 'url' => route('coordinator.users.management')],
                ['label' => 'View Account', 'url' => null],
            ],
            
            // URDS
            'urds-dashboard' => [
                ['label' => 'URDS Dashboard', 'url' => null],
            ],
            'list.for.approval.proposals' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Proposals for Approval', 'url' => null],
            ],
            'call.for.proposals' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Call for Proposals', 'url' => null],
            ],
            'edit.call.for.proposals' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Call for Proposals', 'url' => route('call.for.proposals')],
                ['label' => 'Update Call for Proposals', 'url' => null],
            ],
            'update.thematic.area'=> [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Call for Proposals', 'url' => route('call.for.proposals')],
                ['label' => 'Update Thematic Areas', 'url' => null],
            ],
            'banner.announcements' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Banner Announcements', 'url' => route('banner.announcements')],
            ],
            'upload.banner.announcements' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Banner Announcements', 'url' => route('banner.announcements')],
                ['label' => 'Upload', 'url' => null],
            ],
            'list.panelist' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Panelists', 'url' => null],
            ],
            'add.panelist' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Panelists', 'url' => route('list.panelist')],
                ['label' => 'Add Panelist', 'url' => null],
            ],
            'urds.list.research' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Research', 'url' => null],
            ],
            'urds.view.research' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Research', 'url' => route('urds.list.research')],
                ['label' => 'View Research', 'url' => null],
            ],
            'urds-reports' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Reports', 'url' => null],
            ],
            'view.rated.proposals' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Research Colloquium', 'url' => null],
            ],
            'panelist.with.ratings' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Panelist Proposal Ratings', 'url' => null],
            ],
            'display.panelist.ratings.for.printing' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Panelist Proposal Ratings', 'url' => route('panelist.with.ratings')],
                ['label' => 'Panelist Ratings', 'url' => null],
            ],

            // Management policy (URDS)
            'management-policy' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Management Policy', 'url' => null],
            ],
            'urds.users.management' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'User Account Management', 'url' => null],
            ],
            'urds.view.user.account' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'User Account Management', 'url' => route('urds.users.management')],
                ['label' => 'View Account', 'url' => null],
            ],
            'admin.audit-logs.archives' => [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Management Policy', 'url' => route('management-policy')],
                ['label' => 'Archive Audit Logs', 'url' => null],
            ],
        ];

        // This dynamically handles the public 'view research' page
        if ($routeName === 'public.view.research') {
            return [
                ['label' => 'Home', 'url' => route('home')],
                // We link to 'research.all' as the logical parent
                ['label' => 'All Research', 'url' => route('research.all')], 
                // This uses the $modelTitle (e.g., the research title)
                //['label' => ($this->modelTitle ?: 'View Research'), 'url' => null],
                // or defaults to 'View Research' if no title is passed
                ['label' => 'View Research', 'url' => null],
                
            ];
        }
        
        if ($routeName === 'research.update'){
            $researchSlug = Request::route('slug');
            return [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Research', 'url' => route('faculty.list.research')],
                ['label' => 'View Research', 'url' => route('faculty.view.research', $researchSlug)],
                ['label' => 'Update Research', 'url' => null],
            ];
        }

        if ($routeName === 'faculty.view.a.proposal') {
            return [
                ['label' => 'Home', 'url' => route('faculty-dashboard')],
                ['label' => 'Proposal', 'url' => route('proposal-tab')],
                ['label' => ($this->modelTitle ?: 'Proposal Detail'), 'url' => null],
            ];
        }

        if ($routeName === 'coordinator.view.a.proposal') {
            return [
                ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                ['label' => 'Pending Proposals', 'url' => route('list.pending.proposals')],
                ['label' => ($this->modelTitle ?: 'Proposal Detail'), 'url' => null],
            ];
        }

        if ($routeName === 'urds.view.a.proposal') {
            $proposalSlug = Request::route('slug');
            $proposal = Research::where('slug', $proposalSlug)->firstOrFail();
            $status = $proposal->proposal_status_id ?? null;

            if ($status === 6) {
                return [
                    ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                    ['label' => 'Proposals for Approval', 'url' => route('list.for.approval.proposals', ['view' => 'forApproval'])],
                    ['label' => 'Proposal Detail', 'url' => null],
                ];
            }

            if (in_array($status, [7, 8])) {
                return [
                    ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                    ['label' => 'Research Colloquium', 'url' => route('view.rated.proposals', ['view' => 'ratedProposal'])],
                    ['label' => 'Proposal Detail', 'url' => null],
                ];
            }

            // default fallback
            return [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Proposal Detail', 'url' => null],
            ];
        }

        if($routeName === 'admin.view.panelist.rating'){
            $proposalSlug = Request::route('slug');
            $proposal = Research::where('slug', $proposalSlug)->firstOrFail();
            return
            [
                ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                ['label' => 'Research Colloquium', 'url' => route('view.rated.proposals', ['view' => 'ratedProposal'])],
                ['label' => 'Proposal Detail', 'url' => route('urds.view.a.proposal', $proposal->slug)],
                ['label' => 'Panelist Ratings', 'url' => null],
            ];
        }

        if ($routeName === 'notifications-tab') {
            if ($user->user_role === 'faculty') {
                return [
                    ['label' => 'Home', 'url' => route('faculty-dashboard')],
                    ['label' => 'Notifications', 'url' => null],
                ];
            }

            if ($user->user_role === 'coordinator') {
                return [
                    ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                    ['label' => 'Notifications', 'url' => null],
                ];
            }

            if ($user->user_role === 'admin') {
                return [
                    ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                    ['label' => 'Notifications', 'url' => null],
                ];
            }
        }

        if ($routeName === 'my-account-tab') {
            if ($user->user_role === 'faculty') {
                return [
                    ['label' => 'Home', 'url' => route('faculty-dashboard')],
                    ['label' => 'My Account', 'url' => null],
                ];
            }

            if ($user->user_role === 'coordinator') {
                return [
                    ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                    ['label' => 'My Account', 'url' => null],
                ];
            }

            if ($user->user_role === 'admin') {
                return [
                    ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                    ['label' => 'My Account', 'url' => null],
                ];
            }
        }


        if ($routeName === 'account-settings') {
            if ($user->user_role === 'faculty') {
                return [
                    ['label' => 'Home', 'url' => route('faculty-dashboard')],
                    ['label' => 'My Account', 'url' => route('my-account-tab')],
                    ['label' => 'Account Settings', 'url' => null],
                ];
            }

            if ($user->user_role === 'coordinator') {
                return [
                    ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                    ['label' => 'My Account', 'url' => route('my-account-tab')],
                    ['label' => 'Account Settings', 'url' => null],
                ];
            }

            if ($user->user_role === 'admin') {
                return [
                    ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                    ['label' => 'My Account', 'url' => route('my-account-tab')],
                    ['label' => 'Account Settings', 'url' => null],
                ];
            }
        }

        if ($routeName === 'user-acc-management.pending') {
            if ($user->user_role === 'coordinator') {
                return [
                    ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')],
                    ['label' => 'Pending User', 'url' => null],
                ];
            }

            if ($user->user_role === 'admin') {
                return [
                    ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')],
                    ['label' => 'Pending User', 'url' => null],
                ];
            }
        }

        if ($routeName && isset($routeMap[$routeName])) {
            return $routeMap[$routeName];
        }

        $segments = Request::segments();
        $items = [];
        if ($user && $user->user_role === 'admin') {
            $items[] = ['label' => 'URDS Dashboard', 'url' => route('urds-dashboard')];
        } elseif ($user && $user->user_role === 'faculty') {
            $items[] = ['label' => 'Home', 'url' => route('faculty-dashboard')];
        } elseif ($user && $user->user_role === 'coordinator') {
            $items[] = ['label' => 'Coordinator Dashboard', 'url' => route('coordinator-dashboard')];
        } else {
            $items[] = ['label' => 'Home', 'url' => route('home')];
        }

        $path = '';
        $prettyMap = [
            'about' => 'About TUP Saliksik',
            'proposal' => 'Proposal',
            'proposal-tab' => 'Proposal',
            'research' => 'Research',
            'research-tab' => 'Research',
            'notifications-tab' => 'Notifications',
            'my-account' => 'My Account',
            'help-and-info' => 'Help & Info',
            'login' => 'Login / Register',
            'register' => 'Register',
            'urds-dashboard' => 'URDS Dashboard',
            'coordinator-dashboard' => 'Coordinator Dashboard',
            'faculty-dashboard' => 'Home',
            'panelist' => 'Panelist',
            'pending-proposals' => 'Pending Proposals',
            'banner-announcements' => 'Banner Announcements',
            'call.for.proposals' => 'Call for Proposals',
        ];

        foreach ($segments as $i => $segment) {
            $path .= '/' . $segment;

            if (isset($prettyMap[$segment])) {
                $label = $prettyMap[$segment];
            } elseif (is_numeric($segment)) {
                $label = $this->modelTitle ?? $segment;
            } else {
                $label = Str::title(str_replace(['-', '_'], ' ', $segment));
            }

            if ($i === count($segments) - 1) {
                $items[] = ['label' => $label, 'url' => null];
            } else {
                $items[] = ['label' => $label, 'url' => url($path)];
            }
        }

        return $items;
    }

    public function render()
    {
        return view('components.breadcrumb');
    }
}
