@extends('be.master')

@section('menu')
    @include('be.menu')
@endsection
@push('styles')
<style>
.transaction-topbar { display:flex;align-items:center;justify-content:space-between;background:#fff;padding:20px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.05);}
.vtype-btns { display:flex;gap:18px; }
.vtype-btn { background:#1d2951;color:#fff;border:none;border-radius:12px;padding:12px 22px;font-weight:700;cursor:pointer;box-shadow:0 6px 18px rgba(29,41,81,0.08); }
.vtype-btn.selected{ background:#2b2f56;}

.btn-enter{ background:linear-gradient(90deg,#ff1e8c,#7b1fa2);color:#fff;border:none;padding:10px 18px;border-radius:12px;font-weight:700;box-shadow:0 8px 20px rgba(123,31,162,0.18); }
.btn-exit{ background:#2b2f56;color:#fff;border:none;padding:10px 14px;border-radius:10px;font-weight:700; }

.transaction-main{ display:grid;grid-template-columns:1fr 340px;gap:24px;padding:20px 0;}

/* Left panel: date + location cards */
.loc-cards{ display:flex;gap:18px;flex-wrap:wrap;margin-bottom:18px; }
.loc-card{ background:#fff;border-radius:14px;width:220px;min-height:220px;padding:18px;text-align:center;box-shadow:0 12px 30px rgba(50,50,93,0.06);}

.building-icon{
    width:70px;
    height:70px;
    margin:0 auto 20px;
    border-radius:20px;
    background:linear-gradient(135deg,#ff1493,#8a2be2);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:28px;
    color:white;
}

.loc-name{
    font-size:18px;
    font-weight:700;
    margin-bottom:10px;
}

.status-row{
    display:flex;
    justify-content:center;
    gap:15px;
    font-size:18px;
    font-weight:700;
}

.green{
    color:green;
}
.white{
    color:#333;
}

.btn-sign-out{
    background:#fff;
    color:#333;
    border:1px solid #ddd;
    border-radius:6px;
    padding:8px 15px;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
}

.btn-sign-out:hover{
    background:#f5f5f5;
}

.slot-container{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:10px;
}

.slot-item{
    font-size:18px;
    font-weight:bold;
}

.slot-item i{
    margin-right:4px;
}

.loc-card{
    cursor:pointer;
    transition:.3s;
    border:3px solid transparent;
}

.loc-card:hover{
    transform:translateY(-5px);
}

.loc-card.selected{
    border:3px solid #e91e8c;
}

.vtype-btn{
    background:#1d2951;
    min-width:110px;
}

.vtype-btn.selected{
    background:#e91e8c;
}
.loc-card.selected { border-color: #b62e79; transform: scale(1.03); }
.loc-card .loc-name { font-size: 15px; font-weight: 700; margin-bottom: 6px; }
.loc-card .loc-max { font-size: 11px; opacity: 0.75; margin-bottom: 10px; }
.loc-card .loc-slots { display: flex; gap: 14px; font-size: 12px; }
.loc-slot { display: flex; align-items: center; gap: 5px; font-weight: 600; }
.loc-slot i { font-size: 14px; }

.clock-card{ background: url('{{ asset("be/assets/img/curved-images/curved-11.jpg") }}') center/cover no-repeat; color:#fff; border-radius:14px; width:220px; height:220px; padding:18px; display:flex; flex-direction:column; align-items:center; justify-content:center; box-shadow:0 12px 30px rgba(50,50,93,0.06); position:relative; overflow:hidden }
.clock-card::after{ content:""; position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0.18), rgba(0,0,0,0.12)); }
.clock-day { font-size: 18px; font-weight: 600; margin-bottom: 6px; z-index:2 }
.clock-date { font-size: 13px; opacity: 0.95; margin-bottom: 6px; z-index:2 }
.clock-time { font-size: 26px; font-weight: 800; letter-spacing: 2px; z-index:2 }
.clock-logo{ width:70px; margin-bottom:8px; margin-top: 6px; z-index:2; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.25)); }

/* Transaction form */
.trans-form-card { background: #fff; border-radius: 10px; box-shadow: 0 1px 6px rgba(0,0,0,0.07); padding: 20px; }
.trans-form-title { color: #e91e8c; font-size: 15px; font-weight: 700; margin-bottom: 16px; }
.trans-form-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.trans-input {
    width: 100%; padding: 10px 14px; border: 2px solid #e91e8c;
    border-radius: 6px; font-size: 13px; font-family: 'Poppins', sans-serif;
    outline: none; color: #333;
}
.trans-input:focus { box-shadow: 0 0 0 3px rgba(233,30,140,0.12); }
.trans-form-actions { display: flex; justify-content: flex-end; margin-top: 12px; }
.btn-exit { background: linear-gradient(135deg, #7b1fa2, #e91e8c); color: #fff; border: none; border-radius: 6px; padding: 9px 20px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 7px; }
.btn-enter { background: linear-gradient(135deg, #e91e8c, #7b1fa2); color: #fff; border: none; border-radius: 6px; padding: 9px 20px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 7px; }

/* Right panel: tickets */
.tickets-panel{ }
.tickets-header{ display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;}
.tickets-title{ font-weight:700;color:#333;}
.btn-view-all{ background:#fff;border:1px solid #f0cbe6;color:#7b1fa2;border-radius:10px;padding:8px 12px;font-weight:700 }
.ticket-item{ background:#fff;border-radius:12px;padding:12px;box-shadow:0 8px 24px rgba(50,50,93,0.04);margin-bottom:12px;display:flex;justify-content:space-between;align-items:center}
.ticket-item.highlight{ border:2px solid rgba(123,31,162,0.18); box-shadow:0 12px 30px rgba(123,31,162,0.06); }
.ticket-info { font-size: 11px; color: #555; }
.ticket-num { font-size: 12px; font-weight: 700; color: #222; margin-top: 2px; cursor: pointer; }
.ticket-num:hover { color: #e91e8c; text-decoration: underline; }
.ticket-price { font-size: 13px; font-weight: 700; color: #333; }
.ticket-pdf-btn{ background:#fff;border:1px solid #eee;padding:8px 10px;border-radius:10px;color:#7b1fa2;font-weight:700 }
.ticket-pdf-btn:hover{ background:#fbf6ff }

.loc-choose{ background:#fff;border-radius:10px;padding:10px;border:1px solid #f0f0f5;cursor:pointer;min-width:150px }
.loc-choose.chosen{ outline:3px solid rgba(123,31,162,0.12) }
.vtype-choose{ background:#fff;border:1px solid #eee;padding:10px;border-radius:8px;cursor:pointer }
.vtype-choose.chosen{ background:linear-gradient(90deg,#ff1e8c,#7b1fa2);color:#fff }

.modal-overlay{ position:fixed;inset:0;background:rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;z-index:9999 }
.modal-box{ background:#fff;padding:18px;border-radius:12px;box-shadow:0 24px 60px rgba(0,0,0,0.3) }
</style>
@endpush
@section('main')

{{-- Success modal (new ticket) --}}
@if(session('total_bayar') !== null)
<div id="payModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-total">Total Bayar : Rp {{ number_format(session('total_bayar'),0,',','.') }}</div>
        <button class="modal-btn" onclick="document.getElementById('payModal').style.display='none'">OK</button>
    </div>
</div>
@endif

<!-- Topbar with vehicle type buttons -->
<div class="transaction-topbar">
    <div>
        <div class="breadcrumb">Pages / Transaction</div>
        <span>Transaction</span>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        <div class="vtype-btns" id="vtypeBtns">
                        @foreach($vehicleTypes as $vt)
                                <button class="vtype-btn {{ $loop->first ? 'selected' : '' }}" data-id="{{ $vt->id }}" data-jenis="{{ $vt->jenis }}" onclick="selectVehicleType(this)">
                                        {{ strtoupper($vt->jenis === 'motorcycle' ? 'MOTORCYCLE' : ($vt->jenis === 'car' ? 'CAR' : 'OTHER')) }}
                                </button>
                        @endforeach
        </div>
        <button class="btn-enter" onclick="enterVehicle()"><i class="fa-solid fa-plus"></i> ENTER VEHICLE</button>
        <a href="{{ route('logout') }}" class="btn-sign-out"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
    </div>
</div>

<div class="transaction-main">
    <!-- Left -->
    <div>
        <div class="loc-cards">
            <!-- Clock card -->
            <div class="clock-card">
           <img src="{{ asset('be/assets/img/parkir.png') }}" class="clock-logo">
            <div class="clock-day" id="clockDay"></div>
            <div class="clock-date" id="clockDate"></div>
            <div class="clock-time" id="clockTime"></div>
        </div>

            @foreach($locations as $loc)
            <div class="loc-card {{ $loop->first ? 'selected' : '' }}"
                id="locCard{{ $loc->id }}"
                data-id="{{ $loc->id }}"
                onclick="selectLocation(this)">

         <div class="building-icon">
            <i class="fa-solid fa-building-columns"></i>
        </div>

        <div class="loc-name">
            {{ $loc->location_name }}
        </div>

        <div class="loc-max">

    Capacity

</div>

<hr style="margin:15px 0;border:1px solid #eee;">

<div class="slot-container">

    <div class="slot-item">

        <i class="fas fa-motorcycle text-success"></i>

        {{ $locationSlots[$loc->id]['motorcycle'] }}

    </div>

    <div class="slot-item">

        <i class="fas fa-car text-success"></i>

        {{ $locationSlots[$loc->id]['car'] }}

    </div>

    <div class="slot-item">

        <i class="fas fa-truck text-success"></i>

        {{ $locationSlots[$loc->id]['other'] }}

    </div>

</div>
    </div>
            @endforeach
        </div>

        <!-- Transaction form -->
        <div class="trans-form-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <div class="trans-form-title">Transaction Input Form</div>
                <form id="exitForm" method="POST" action="{{ route('transaction.exit') }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="no_tiket" id="hiddenNoTiket">
                    <input type="hidden" name="no_polisi" id="hiddenNoPolisi">
                    <button type="button" class="btn-exit" onclick="exitVehicle()"><i class="fa-solid fa-plus"></i> EXIT VEHICLE</button>
                </form>
            </div>
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif
            <div class="trans-form-fields">
                <div>
                    <label style="font-size:11px;color:#aaa;font-weight:600;">Ticket Number</label>
                    <input type="text" id="noTiketInput" class="trans-input" placeholder="">
                </div>
                <div>
                    <label style="font-size:11px;color:#aaa;font-weight:600;">Police Number</label>
                    <input type="text" id="noPolisiInput" class="trans-input" placeholder="">
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Tickets -->
    <div class="tickets-panel">
        <div class="tickets-header">
            <div class="tickets-title">Tickets</div>
            <a href="{{ route('transaction.all') }}" class="btn-view-all">VIEW ALL</a>
        </div>
        @forelse($tickets->take(10) as $ticket)
        <div class="ticket-item" data-id="{{ $ticket->id }}">
            <div>
                <div class="ticket-info">{{ optional($ticket->masuk)->format('Y-m-d h:m:s') }}</div>
                <div class="ticket-num" onclick="fillTicket('{{ $ticket->no_tiket }}')">#{{ $ticket->no_tiket }}</div>
            </div>
            <div style="text-align:right;">
                @if($ticket->total_bayar !== null)
                    <div class="ticket-price">Rp {{ number_format($ticket->total_bayar,0,',','.') }}</div>
                @endif
                <a href="{{ route('transaction.pdf', $ticket->id) }}" target="_blank" class="ticket-pdf-btn">
                    <i class="fa-solid fa-file-pdf"></i> PDF
                </a>
            </div>
        </div>
        @empty
        <div style="text-align:center;color:#aaa;padding:20px;font-size:13px;">No tickets yet</div>
        @endforelse
    </div>
</div>

<!-- Hidden forms -->
<form id="enterForm" method="POST" action="{{ route('transaction.enter') }}" style="display:none;">
    @csrf
    <input type="hidden" name="id_lokasi" id="selectedLokasi" value="{{ $locations->first()?->id }}">
    <input type="hidden" name="id_jenis" id="selectedJenis" value="{{ $vehicleTypes->first()?->id }}">
</form>

@php $createdTicketId = session('created_ticket'); @endphp



@push('scripts')
<script>
let selectedLocId = {{ $locations->first()?->id ?? 'null' }};
let selectedVtId = {{ $vehicleTypes->first()?->id ?? 'null' }};
let serverTime = {{ $serverTime ?? 'null' }};

function selectLocation(el) {
    document.querySelectorAll('.loc-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    selectedLocId = el.dataset.id;
    document.getElementById('selectedLokasi').value = selectedLocId;
}

function selectVehicleType(el) {
    document.querySelectorAll('.vtype-btn').forEach(b => b.classList.remove('selected'));
    el.classList.add('selected');
    selectedVtId = el.dataset.id;
    document.getElementById('selectedJenis').value = selectedVtId;
}

function enterVehicle() {
    document.getElementById('selectedLokasi').value = selectedLocId;
    document.getElementById('selectedJenis').value = selectedVtId;
    document.getElementById('enterForm').submit();
}

// ensure hidden inputs set on load
document.addEventListener('DOMContentLoaded', function(){
    const selLok = document.getElementById('selectedLokasi');
    const selJenis = document.getElementById('selectedJenis');
    if (selLok && (selLok.value === '' || selLok.value === undefined)) {
        selLok.value = selectedLocId ?? '';
    }
    if (selJenis && (selJenis.value === '' || selJenis.value === undefined)) {
        selJenis.value = selectedVtId ?? '';
    }
});

// highlight created ticket if any
document.addEventListener('DOMContentLoaded', function(){
    const created = {{ $createdTicketId ?? 'null' }};
    if (created) {
        const el = document.querySelector('.ticket-item[data-id="' + created + '"]');
        if (el) {
            el.classList.add('highlight');
            setTimeout(() => el.classList.remove('highlight'), 8000);
            el.scrollIntoView({behavior:'smooth', block:'center'});
        }
    }
});

function exitVehicle() {
    const noTiket = document.getElementById('noTiketInput').value.trim();
    const noPolisi = document.getElementById('noPolisiInput').value.trim();
    if (!noTiket || !noPolisi) {
        alert('Isi Ticket Number dan Police Number!');
        return;
    }
    document.getElementById('hiddenNoTiket').value = noTiket;
    document.getElementById('hiddenNoPolisi').value = noPolisi;
    document.getElementById('exitForm').submit();
}

function fillTicket(noTiket) {
    document.getElementById('noTiketInput').value = noTiket;
}

// Clock
function updateClock() {
    // use server time baseline if provided
    if (typeof serverTime !== 'undefined' && serverTime) {
        // serverTime is epoch seconds
        if (!window._serverTimeOffset) {
            window._serverTimeOffset = (Date.now()/1000) - serverTime;
        }
        var now = new Date((Date.now()/1000 - window._serverTimeOffset) * 1000);
    } else {
        var now = new Date();
    }

    const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    document.getElementById('clockDay').textContent = days[now.getDay()];
    document.getElementById('clockDate').textContent =
        now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();

    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');

    document.getElementById('clockTime').textContent =
        h + ' : ' + m + ' : ' + s;
}

updateClock();
setInterval(updateClock, 1000);

// Init selectedJenis from first button
const firstVtype = document.querySelector('.vtype-btn');
if (firstVtype) selectedVtId = firstVtype.dataset.id;
document.getElementById('selectedJenis').value = selectedVtId;
</script>
@endpush
@endsection