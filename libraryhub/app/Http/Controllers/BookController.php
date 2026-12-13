<?php
namespace App\Http\Controllers;
use App\Models\{Book,Category}; use Illuminate\Http\Request; use Illuminate\Support\Facades\Storage; use Illuminate\Validation\Rule;
class BookController {
 public function index(Request $r){$q=Book::with('category')->where('is_active',true); if($r->filled('q')){$term=$r->q;$q->where(fn($x)=>$x->where('title','like',"%$term%")->orWhere('author','like',"%$term%")->orWhere('isbn','like',"%$term%"));} if($r->filled('category'))$q->where('category_id',$r->integer('category')); $books=$q->orderBy('title')->paginate(12)->withQueryString();$categories=Category::orderBy('name')->get();return view('books.index',compact('books','categories'));}
 public function show(Book $book){abort_unless($book->is_active,404);return view('books.show',compact('book'));}
 public function create(){ $categories=Category::orderBy('name')->get();return view('librarian.books.form',['book'=>new Book,'categories'=>$categories]); }
 public function store(Request $r){$data=$this->validated($r);if($r->hasFile('cover'))$data['cover_path']=$r->file('cover')->store('covers','public');unset($data['cover']);Book::create($data);return redirect()->route('home')->with('success','Book added successfully.');}
 public function edit(Book $book){$categories=Category::orderBy('name')->get();return view('librarian.books.form',compact('book','categories'));}
 public function update(Request $r,Book $book){$data=$this->validated($r,$book);if($r->hasFile('cover')){if($book->cover_path)Storage::disk('public')->delete($book->cover_path);$data['cover_path']=$r->file('cover')->store('covers','public');}unset($data['cover']);$book->update($data);return redirect()->route('home')->with('success','Book updated.');}
 public function destroy(Book $book){if($book->cover_path)Storage::disk('public')->delete($book->cover_path);$book->delete();return back()->with('success','Book deleted.');}
 private function validated(Request $r,?Book $book=null):array{return $r->validate(['category_id'=>'required|exists:categories,id','title'=>'required|string|max:255','author'=>'required|string|max:180','isbn'=>['required','string','max:30',Rule::unique('books','isbn')->ignore($book?->id)],'description'=>'nullable|string','published_year'=>'nullable|integer|min:1400|max:'.(date('Y')+1),'publisher'=>'nullable|string|max:180','total_copies'=>'required|integer|min:1|max:10000','available_copies'=>'required|integer|min:0|lte:total_copies','is_active'=>'nullable|boolean','cover'=>'nullable|image|max:2048']);}
}
