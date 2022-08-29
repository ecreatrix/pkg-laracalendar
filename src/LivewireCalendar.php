<?php

namespace Wa\LivewireCalendar;

use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Class LivewireCalendar
 * @package Wa\LivewireCalendar
 * @property Carbon $startsAt
 * @property Carbon $endsAt
 * @property Carbon $gridStartsAt
 * @property Carbon $gridEndsAt
 * @property int $weekStartsAt
 * @property int $weekEndsAt
 * @property string $calendarView
 * @property string $dayView
 * @property string $eventView
 * @property string $dayOfWeekView
 * @property string $beforeCalendarWeekView
 * @property string $afterCalendarWeekView
 * @property string $dragAndDropClasses
 * @property int $pollMillis
 * @property string $pollAction
 * @property boolean $dragAndDropEnabled
 * @property boolean $dayClickEnabled
 * @property boolean $eventClickEnabled
 */
class LivewireCalendar extends Component {
    public $afterCalendarView;

    public $beforeCalendarView;

    public $calendarView;

    public $dayClickEnabled;

    public $dayOfWeekView;

    public $dayView;

    public $dragAndDropClasses;

    public $dragAndDropEnabled;

    public $endsAt;

    public $eventClickEnabled;

    public $eventView;

    public $gridEndsAt;

    public $gridStartsAt;

    public $month;

    public $pollAction;

    public $pollMillis;

    public $startsAt;

    public $weekEndsAt;

    public $weekStartsAt;

    protected $casts = [
        'startsAt'     => 'date',
        'endsAt'       => 'date',
        'gridStartsAt' => 'date',
        'gridEndsAt'   => 'date',
    ];

    protected $listeners = [
        'refreshCalendar' => 'mount',
    ];

    public function afterMount( $extras = [] ) {
        //
    }

    public function calculateGridStartsEnds() {
        $this->gridStartsAt = $this->startsAt->clone()->startOfWeek( $this->weekStartsAt );
        $this->gridEndsAt   = $this->endsAt->clone()->endOfWeek( $this->weekEndsAt );
    }

    public function events(): Collection {
        return collect();
    }

    public function getEventsForDay( $day, Collection $events ): Collection {
        return $events
            ->filter( function ( $event ) use ( $day ) {
                return Carbon::parse( $event['date'] )->isSameDay( $day );
            } );
    }

    public function goToCurrentMonth() {
        $this->startsAt = Carbon::today()->startOfMonth()->startOfDay();
        $this->endsAt   = $this->startsAt->clone()->endOfMonth()->startOfDay();

        $this->calculateGridStartsEnds();

        $this->month = Carbon::now()->format( 'F' );
    }

    public function goToNextMonth() {
        $this->startsAt->addMonthNoOverflow();
        $this->endsAt->addMonthNoOverflow();

        $this->month = $this->startsAt->format( 'F' );

        clock( $this->startsAt );
        clock( $this->month );
        clock( $this->calculateGridStartsEnds();

            $this->calculateGridStartsEnds();
        }

        public function goToPreviousMonth() {
            $this->startsAt->subMonthNoOverflow();
            $this->endsAt->subMonthNoOverflow();

            $this->month = $this->startsAt->format( 'F' );

            clock( 'previous' );
            $this->calculateGridStartsEnds();
        }

        /**
         * @throws Exception
         */
        public function monthGrid() {
            $firstDayOfGrid = $this->gridStartsAt;
            $lastDayOfGrid  = $this->gridEndsAt;

            $numbersOfWeeks = $lastDayOfGrid->diffInWeeks( $firstDayOfGrid ) + 1;
            $days           = $lastDayOfGrid->diffInDays( $firstDayOfGrid ) + 1;

            if ( $days % 7 != 0 ) {
                throw new Exception( "Livewire Calendar not correctly configured. Check initial inputs." );
            }

            $monthGrid  = collect();
            $currentDay = $firstDayOfGrid->clone();

            while ( ! $currentDay->greaterThan( $lastDayOfGrid ) ) {
                $monthGrid->push( $currentDay->clone() );
                $currentDay->addDay();
            }

            $monthGrid = $monthGrid->chunk( 7 );
            if ( $monthGrid->count() != $numbersOfWeeks ) {
                throw new Exception( "Livewire Calendar calculated wrong number of weeks. Sorry :(" );
            }

            return $monthGrid;
        }

        public function mount( $initialYear = null,
            $initialMonth = null,
            $weekStartsAt = null,
            $calendarView = null,
            $dayView = null,
            $eventView = null,
            $dayOfWeekView = null,
            $dragAndDropClasses = null,
            $beforeCalendarView = null,
            $afterCalendarView = null,
            $pollMillis = null,
            $pollAction = null,
            $dragAndDropEnabled = true,
            $dayClickEnabled = true,
            $eventClickEnabled = true,
            $extras = [] ) {
            $this->weekStartsAt = $weekStartsAt ?? Carbon::SUNDAY;
            $this->weekEndsAt   = Carbon::SUNDAY == $this->weekStartsAt ? Carbon::SATURDAY
            : collect( [0, 1, 2, 3, 4, 5, 6] )->get( $this->weekStartsAt + 6 - 7 );

            $initialYear  = $initialYear ?? Carbon::today()->year;
            $initialMonth = $initialMonth ?? Carbon::today()->month;

            $this->startsAt = Carbon::createFromDate( $initialYear, $initialMonth, 1 )->startOfDay();
            $this->endsAt   = $this->startsAt->clone()->endOfMonth()->startOfDay();

            $this->calculateGridStartsEnds();

            $this->setupViews( $calendarView, $dayView, $eventView, $dayOfWeekView, $beforeCalendarView, $afterCalendarView );

            $this->setupPoll( $pollMillis, $pollAction );

            $this->dragAndDropEnabled = $dragAndDropEnabled;
            $this->dragAndDropClasses = $dragAndDropClasses ?? 'border border-primary border-1';

            $this->dayClickEnabled   = $dayClickEnabled;
            $this->eventClickEnabled = $eventClickEnabled;

            $this->month = Carbon::now()->format( 'F' );
            $this->afterMount( $extras );
        }

        public function onDayClick( $year, $month, $day ) {
            //
        }

        public function onEventClick( $eventId ) {
            //
        }

        public function onEventDropped( $eventId, $dateString, $year, $month, $day ) {
            //
        }

        /**
         * @return Factory|View
         * @throws Exception
         */
        public function render() {
            $events = $this->events();

            return view( $this->calendarView )
                ->with( [
                    'componentId'     => $this->id,
                    'monthGrid'       => $this->monthGrid(),
                    'events'          => $events,
                    'getEventsForDay' => function ( $day ) use ( $events ) {
                        return $this->getEventsForDay( $day, $events );
                    },
                ] );
        }

        public function setCalendarStart() {
        }

        public function setupPoll( $pollMillis, $pollAction ) {
            $this->pollMillis = $pollMillis;
            $this->pollAction = $pollAction;
        }

        public function setupViews( $calendarView = null,
            $dayView = null,
            $eventView = null,
            $dayOfWeekView = null,
            $beforeCalendarView = null,
            $afterCalendarView = null ) {
            $this->calendarView  = $calendarView ?? 'livewire-calendar::calendar';
            $this->dayView       = $dayView ?? 'livewire-calendar::day';
            $this->eventView     = $eventView ?? 'livewire-calendar::event';
            $this->dayOfWeekView = $dayOfWeekView ?? 'livewire-calendar::day-of-week';

            $this->beforeCalendarView = $beforeCalendarView ?? null;
            $this->afterCalendarView  = $afterCalendarView ?? null;
        }
    }
