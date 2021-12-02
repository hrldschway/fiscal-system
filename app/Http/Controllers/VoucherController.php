<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vouchers = Voucher::latest()->paginate();
        
        return view('voucher.index', compact('vouchers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('voucher.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VoucherRequest $request)
    {
        // dd($request->all());
        $voucher = new Voucher($request->validated());
        $voucher->save();

        if ($request->from) {
            // return redirect($request->from)->withStatus('Voucher was added.');
            return redirect($request->from . '?voucherId=' . $voucher->id)->with(['status' => 'Voucher was added.']);
        } 

        return redirect()->route('vouchers.index')->withStatus('Voucher was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function show(Voucher $voucher)
    {
        $cards = $voucher->cards()->paginate();
        $totalAmountCard = $voucher->cards()->sum('amount');

        return view('voucher.show', compact('voucher', 'cards', 'totalAmountCard'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function edit(Voucher $voucher)
    {
        return view('voucher.edit', compact('voucher'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function update(VoucherRequest $request, Voucher $voucher)
    {
        $voucher->fill($request->validated())->save();

        return redirect()->route('vouchers.index')->withStatus('Voucher was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('vouchers.index')->withStatus('Voucher was deleted!');
    }

    public function attachVoucher(Board $board, Card $card)
    {
        return view('voucher.attach-voucher-form', compact('board', 'card'));
    }
}
