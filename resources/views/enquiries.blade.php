@extends('layouts.app')
@section('content')
<div class="crumb">Workspace / Enquiries</div><div class="page-heading"><div><h1>Customer enquiries</h1><p>Messages received through your published websites.</p></div></div><div class="panel review-panel">@forelse($items as $item)<article class="source-item"><div class="row-between"><b>{{ $item->name }}</b><small>{{ $item->created_at->diffForHumans() }}</small></div><p>{{ $item->website->business->name }} · {{ $item->email }}</p><p>{{ $item->message }}</p></article>@empty<p>No enquiries yet. Messages will appear here when customers submit the contact form.</p>@endforelse {{ $items->links() }}</div>
@endsection
