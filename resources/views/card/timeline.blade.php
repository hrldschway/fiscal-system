@extends('../layout/' . $layout)

@section('subhead')
<title>Obligation Request Details</title>
@endsection
@section('subcontent')
<div class="intro-y flex mt-8">
    <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">Obligation Request Timeline</h2>
</div>


<div class="relative w-1/2 m-8">
    <div class="border-r-2 border-gray-500 absolute h-full top-0" style="left: 15px"></div>
    <ul class="list-none m-0 p-0">
        @foreach($card->tasks as $task)
        <li class="mb-8">
            <div class="flex items-start mb-5">
                <div class="bg-gray-500 rounded-full h-8 w-8"></div>
                <div class="flex flex-col">
                    <div class="flex-1 ml-4 font-medium">{{ date('F j, Y H:iA', strtotime($board->created_at)) }}</div>
                    <div class="flex-1 ml-4">Department: <span class="font-medium">{{ $task->board->name }}</span></div>
                    <div class="flex-1 ml-4">Status: <span class="font-medium">{{ $card->state }}</span></div>
                    <div class="flex-1 ml-4">Last Date Moved: 
                        <span
                            class="font-medium">{{ date('F j, Y H:iA', strtotime($task->pivot->updated_at)) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-start mb-5">
                <div class="bg-gray-500 rounded-full h-8 w-8"></div>
                <div class="flex flex-col">
                    <div class="flex-1 ml-4 font-medium">Current Task</div>
                    @foreach($card->tasks as $task)
                        <div class="flex-1 ml-4"> {{ $task->name }} - {{$task->board->name}} </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-start mb-5">
                <div class="bg-gray-500 rounded-full h-8 w-8"></div>
                <div class="flex flex-col">
                    <div class="flex-1 ml-4 font-medium">Completed Checklist</div>
                    @foreach($card->checklists as $checklist)
                        <div class="flex-1 ml-4"> {{ $checklist->name }}</div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-start mb-5">
                <div class="bg-gray-500 rounded-full h-8 w-8"></div>
                <div class="flex flex-col">
                    <div class="flex-1 ml-4 font-medium">Checklists to be Completed</div>
                    @foreach($task->checklists->diff($card->checklists) as $checklist)
                    <div class="flex-1 ml-4"> {{ $checklist->name }} </div>
                    @endforeach
                </div>
            </div>
        </li>
        @endforeach


            {{-- @foreach($card->histories()->orderBy('id', 'ASC')->get() as $history)
                    <div class=" px-5 py-3 ml-5 flex-1 ">
                        <div class="flex items-center">
                            @foreach($card->tasks as $task)
                            <div class="font-medium">{{ $task->name }}
</div>
@endforeach
<div class="text-xs text-gray-500 ml-auto">
    {{ \Carbon\Carbon::createFromTimeStamp(strtotime($history->updated_at))->diffForHumans() }}
</div>
</div>
<div class="text-gray-600 mt-1">
    {!! nl2br($history->description) !!}
</div>
</div>
@endforeach --}}
{{-- <div class="ml-12">
                        First release of Tailwind CSS
                    </div> --}}

{{-- <li class="mb-2">
            <div class="flex items-center mb-1">
                <div class="bg-gray-500 rounded-full h-8 w-8"></div>
                <div class="flex-1 ml-4 font-medium">{{ date('F j, Y H:i A', strtotime($task->created_at)) }}
{{ $task->name }}</div>
</div>
<div class="ml-12">
    v0.1.0 - v0.2.2
</div>
</li>
<li class="mb-2">
    <div class="flex items-center mb-1">
        <div class="bg-gray-500 rounded-full h-8 w-8"></div>
        <div class="flex-1 ml-4 font-medium">{{ date('F j, Y H:i A', strtotime($card->created_at)) }} -
            {{ $card->payeeable->name }}</div>
    </div>
    <div class="ml-12">
        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus perspiciatis facilis deserunt excepturi
        sunt pariatur consequuntur eveniet molestias ea quia? Magni veniam illo optio tempora modi
        exercitationem qui adipisci ex.
    </div>
</li> --}}
{{-- <li class="mb-2">
        <div class="flex items-center mb-1">
          <div class="bg-gray-500 rounded-full h-8 w-8"></div>
          <div class="flex-1 ml-4 font-medium">July 2018 - More stuff happened</div>
        </div>
        <div class="ml-12">
          Consequuntur odit explicabo officiis veniam incidunt non velit ex consectetur magnam minima vero hic impedit cumque, blanditiis autem distinctio facere dolor atque facilis, eos, labore sunt iusto. Beatae, quas, dolorem?
        </div>
      </li> --}}
</ul>
</div>
@endsection
