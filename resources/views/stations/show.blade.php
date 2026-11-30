<x-app-layout>
<div class="p-6 max-w-xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">
        {{ $station->name }}
    </h1>

    <div class="bg-white p-6 rounded-2xl shadow">

        <div class="text-center mb-6">
            <p class="text-gray-500">Device Control</p>
        </div>

        <!-- ปุ่ม ON -->
        <form action="{{ route('device.on', $station->id) }}" method="POST">
            @csrf
            <button class="w-full mb-4 bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-bold">
                🔌 เปิด (ON)
            </button>
        </form>

        <!-- ปุ่ม OFF -->
        <form action="{{ route('device.off', $station->id) }}" method="POST">
            @csrf
            <button class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-bold">
                ⛔ ปิด (OFF)
            </button>
        </form>

    </div>

</div>
</x-app-layout>