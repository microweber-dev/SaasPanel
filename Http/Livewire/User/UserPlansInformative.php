<?php
namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

class UserPlansInformative extends \Livewire\Component
{
    public $plans = [];
    public $billingInterval = 'monthly';

    public function billingInterval($interval)
    {
        $this->billingInterval = $interval;
    }

    public function render()
    {
        if ($this->billingInterval == 'monthly') {
            $this->plans = $this->getMonthlyPlans();
        } else {
            $this->plans = $this->getAnnualPlans();
        }

        return view('panel::user.livewire.plans-informative');
    }

    public function getMonthlyPlans()
    {

        $monthlyPlans = [];
        $plans = getSubscriptionPlans();
        if (!empty($plans)) {
            $i = 0;
            foreach($plans as $plan) {
                if ($plan['billing_interval'] == 'monthly') {
                    $i++;
                    $monthlyPlans[] = [
                        'name' => $plan['name'],
                        'img' => 'panel/img/mw-plans-png-'.$i.'.png',
                        'description' => $plan['description'],
                    ];
                }
            }
        }

        if (!empty($monthlyPlans)) {
            return $monthlyPlans;
        }

        return [
            [
                'name' => 'Free',
                'img' => 'panel/img/mw-plans-png-1.png',
                'description' => '1 website, 50 pages, <br> 50MB storage',
                'description2' => 'Make a simple and beautiful website with our collection of key blocks.',
                'description3' => 'Free',
                'description4' => '',

            ],
            [
                'name' => 'Personal',
                'img' => 'panel/img/mw-plans-png-2.png',

                'description' => '1 website, 500 pages, <br> 1GB storage',
                'description2' => 'All blocks collection, custom domain, and more. All the features.',
                'description3' => '$10/month',
                'description4' => 'with annual payment (+label-free)',


            ],
            [
                'name' => 'Business',
                'img' => 'panel/img/mw-plans-png-3.png',

                'description' => '5 websites, 500 pages (for each website) <br> 3GB storage',
                'description2' => 'All the Personal Plan features, 5 websites, and code export.',
                'description3' => '$25/month',
                'description4' => 'with annual payment (+label-free)',

            ]
        ];
    }

    public function getAnnualPlans()
    {
        $annualPlans = [];
        $plans = getSubscriptionPlans();
        if (!empty($plans)) {
            $i = 0;
            foreach($plans as $plan) {
                if ($plan['billing_interval'] == 'annually') {
                    $i++;
                    $annualPlans[] = [
                        'name' => $plan['name'],
                        'img' => 'panel/img/mw-plans-png-'.$i.'.png',
                        'description' => $plan['description'],
                    ];
                }
            }
        }

        if (!empty($annualPlans)) {
            return $annualPlans;
        }

        $plans = [
            [
                'name' => 'Free',
                'img' => 'panel/img/mw-plans-png-1.png',
                'description' => '1 website, 50 pages, <br> 50MB storage',
                'description2' => 'Make a simple and beautiful website with our collection of key blocks.',
                'description3' => 'Free',
                'description4' => '',

            ],
            [
                'name' => 'Personal',
                'img' => 'panel/img/mw-plans-png-2.png',

                'description' => '1 website, 500 pages, <br> 1GB storage',
                'description2' => 'All blocks collection, custom domain, and more. All the features.',
                'description3' => '$8/month',
                'description4' => 'with annual payment (+label-free)  <br><br> $10 with monthly payment ',

            ],
            [
                'name' => 'Business',
                'img' => 'panel/img/mw-plans-png-3.png',

                'description' => '5 websites, 500 pages (for each website) <br> 3GB storage',
                'description2' => 'All the Personal Plan features, 5 websites, and code export.',
                'description3' => '$20/month',
                'description4' => 'with annual payment (+label-free)  <br><br> $25 with monthly payment ',
            ]
        ];

        return $plans;
    }
}
