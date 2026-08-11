<?php
declare(strict_types=1);

return [
    'services' => [
        'title'=>'Services','table'=>'services','list'=>['name','includes_text','is_active'],
        'fields'=>[
            'name'=>['label'=>'Name','type'=>'text','required'=>true],
            'description'=>['label'=>'Description','type'=>'textarea','required'=>true],
            'includes_text'=>['label'=>'What is included','type'=>'text','required'=>true],
            'image_url'=>['label'=>'Image URL','type'=>'url','required'=>true],
            'is_active'=>['label'=>'Active','type'=>'checkbox','default'=>1],
        ]
    ],
    'menu_categories' => [
        'title'=>'Menu Categories','table'=>'menu_categories','list'=>['name','slug'],
        'fields'=>[
            'name'=>['label'=>'Name','type'=>'text','required'=>true],
            'slug'=>['label'=>'Slug','type'=>'text','required'=>true,'auto_slug_from'=>'name'],
        ]
    ],
    'menu_items' => [
        'title'=>'Menu Items','table'=>'menu_items','list'=>['name','category_id','price_per_person','is_active'],
        'fields'=>[
            'category_id'=>['label'=>'Category','type'=>'relation','required'=>true,'table'=>'menu_categories','value'=>'id','text'=>'name'],
            'name'=>['label'=>'Name','type'=>'text','required'=>true],
            'description'=>['label'=>'Description','type'=>'textarea','required'=>true],
            'image_url'=>['label'=>'Image URL','type'=>'url','required'=>true],
            'price_per_person'=>['label'=>'Price per person','type'=>'number','step'=>'0.01'],
            'is_vegetarian'=>['label'=>'Vegetarian','type'=>'checkbox'],
            'is_halal'=>['label'=>'Halal','type'=>'checkbox','default'=>1],
            'is_gluten_free'=>['label'=>'Gluten free','type'=>'checkbox'],
            'is_active'=>['label'=>'Active','type'=>'checkbox','default'=>1],
        ]
    ],
    'packages' => [
        'title'=>'Packages','table'=>'packages','list'=>['name','recommended_for','starting_price','is_featured','is_active'],
        'fields'=>[
            'name'=>['label'=>'Name','type'=>'text','required'=>true],
            'description'=>['label'=>'Description','type'=>'textarea','required'=>true],
            'recommended_for'=>['label'=>'Recommended for','type'=>'text','required'=>true],
            'starting_price'=>['label'=>'Starting price','type'=>'number','step'=>'0.01','required'=>true],
            'includes_text'=>['label'=>'Package inclusions','type'=>'textarea','required'=>true],
            'is_featured'=>['label'=>'Featured','type'=>'checkbox'],
            'is_active'=>['label'=>'Active','type'=>'checkbox','default'=>1],
        ]
    ],
    'gallery' => [
        'title'=>'Gallery','table'=>'gallery','list'=>['caption','category','is_active'],
        'fields'=>[
            'caption'=>['label'=>'Caption','type'=>'text','required'=>true],
            'category'=>['label'=>'Category','type'=>'text','required'=>true],
            'image_url'=>['label'=>'Image URL','type'=>'url','required'=>true],
            'is_active'=>['label'=>'Active','type'=>'checkbox','default'=>1],
        ]
    ],
    'testimonials' => [
        'title'=>'Testimonials','table'=>'testimonials','list'=>['customer_name','event_type','rating','is_approved'],
        'fields'=>[
            'customer_name'=>['label'=>'Customer name','type'=>'text','required'=>true],
            'event_type'=>['label'=>'Event type','type'=>'text','required'=>true],
            'review'=>['label'=>'Review','type'=>'textarea','required'=>true],
            'rating'=>['label'=>'Rating','type'=>'number','min'=>1,'max'=>5,'default'=>5],
            'is_approved'=>['label'=>'Approved','type'=>'checkbox','default'=>1],
        ]
    ],
    'blog_posts' => [
        'title'=>'Blog Posts','table'=>'blog_posts','list'=>['title','status','published_at'],
        'fields'=>[
            'title'=>['label'=>'Title','type'=>'text','required'=>true],
            'slug'=>['label'=>'Slug','type'=>'text','required'=>true,'auto_slug_from'=>'title'],
            'excerpt'=>['label'=>'Excerpt','type'=>'textarea','required'=>true],
            'content'=>['label'=>'HTML content','type'=>'textarea','required'=>true,'rows'=>14],
            'image_url'=>['label'=>'Image URL','type'=>'url','required'=>true],
            'status'=>['label'=>'Status','type'=>'select','options'=>['draft'=>'Draft','published'=>'Published'],'default'=>'draft'],
            'published_at'=>['label'=>'Publish date/time','type'=>'datetime-local'],
        ]
    ],
    'staff' => [
        'title'=>'Staff','table'=>'staff','list'=>['full_name','role','phone','employment_status'],
        'fields'=>[
            'full_name'=>['label'=>'Full name','type'=>'text','required'=>true],
            'role'=>['label'=>'Primary role','type'=>'select','options'=>['Chef'=>'Chef','Catering Manager'=>'Catering Manager','Waiter/Waitress'=>'Waiter/Waitress','Driver'=>'Driver','Event Coordinator'=>'Event Coordinator','Accountant'=>'Accountant','Other'=>'Other'],'required'=>true],
            'phone'=>['label'=>'Phone','type'=>'text','required'=>true],
            'email'=>['label'=>'Email','type'=>'email'],
            'daily_rate'=>['label'=>'Daily rate','type'=>'number','step'=>'0.01','default'=>0],
            'employment_status'=>['label'=>'Status','type'=>'select','options'=>['Active'=>'Active','Inactive'=>'Inactive'],'default'=>'Active'],
            'notes'=>['label'=>'Notes','type'=>'textarea'],
        ]
    ],
    'inventory_items' => [
        'title'=>'Inventory Items','table'=>'inventory_items','list'=>['item_name','category','current_quantity','unit','reorder_level','status'],
        'fields'=>[
            'item_name'=>['label'=>'Item name','type'=>'text','required'=>true],
            'sku'=>['label'=>'SKU','type'=>'text','required'=>true],
            'category'=>['label'=>'Category','type'=>'select','options'=>['Ingredient'=>'Ingredient','Drink'=>'Drink','Disposable'=>'Disposable','Equipment'=>'Equipment','Decoration'=>'Decoration','Other'=>'Other'],'required'=>true],
            'unit'=>['label'=>'Unit','type'=>'text','required'=>true],
            'current_quantity'=>['label'=>'Opening/current quantity','type'=>'number','step'=>'0.01','default'=>0],
            'reorder_level'=>['label'=>'Reorder level','type'=>'number','step'=>'0.01','default'=>0],
            'unit_cost'=>['label'=>'Unit cost','type'=>'number','step'=>'0.01','default'=>0],
            'status'=>['label'=>'Status','type'=>'select','options'=>['Active'=>'Active','Inactive'=>'Inactive'],'default'=>'Active'],
            'notes'=>['label'=>'Notes','type'=>'textarea'],
        ]
    ],
];
