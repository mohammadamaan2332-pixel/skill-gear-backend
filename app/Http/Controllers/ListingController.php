$fields = $request->validate([
    'title' => 'required|string',
    'description' => 'required|string',
    'category' => 'required|in:Skill,Gear',
    'type' => 'required|in:Swap,Borrow,Free',
    'condition_or_level' => 'required|string',
    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);