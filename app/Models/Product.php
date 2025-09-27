<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'detail',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
     public function create()
    {
        $companies = Company::all();

        return view('products.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required',
            'detail' => 'required',
        ]);

        Product::create([
                'company_id' => $request->company_id,
                'name' => $request->name,
                'detail' => $request->detail,
            ] );

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }
}
