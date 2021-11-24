<style>
    .dropdown-box {
        width: 130px;
    }

    .dropdown-box__content {
        max-height: 230px;
    }

    .dropdown-toggle:focus {
        border: 2px solid #006eff;
    }

    .dropdown-box__content::-webkit-scrollbar {
        width: 0;
    }

    .year-border {
        border-bottom: 1px solid #d6d6d6;
    }

    .year-border:last-child {
        border-bottom: none;
    }
</style>

<div class="dropdown">
    <div class="intro-x mr-8 flex items-center">
        <span class="font-bold text-gray-700 mr-1 text-lg">FISCAL</span>
        <input type="text" value="{{ $this->selectedYear ?? now()->year }}" class="dropdown-toggle text-gray-700 font-medium text-center p-1 outline-none cursor-pointer hover:border-blue-500 bg-transparent w-16 
        border-2 rounded border-gray-500" readonly>
    </div>
    <div class="dropdown-box">
        <div class="dropdown-box__content overflow-y-scroll h-auto bg-gray-300 rounded-lg boxdark:bg-dark-6 text-gray-700 p-1">
          @foreach ($years as $year)
            <a href="{{ route('dashboard', ['title' => $year->title]) }}" class="w-full focus:outline-none border-none year-border p-2 cursor-pointer hover:bg-gray-400 rounded dark:border-dark-3 flex justify-center">
                <span class="font-medium text-center">{{ $year->title }}</span>
            </a>
          @endforeach
        </div>
    </div>
</div>


