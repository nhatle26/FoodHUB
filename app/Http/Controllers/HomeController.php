<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Lấy tất cả danh mục để hiển thị lên thanh Tabs
        $categories = Category::all();

        // 2. Lấy khu vực từ địa chỉ đã lưu của khách hàng (nếu đã đăng nhập)
        $savedAddress = null;
        $savedArea = null;
        if (Auth::check()) {
            $addressRecord = CustomerAddress::query()
                ->where('user_id', Auth::id())
                ->orderByDesc('is_default')
                ->first();
            $savedAddress = $addressRecord?->address_line;
            $savedArea = $this->extractAreaKeyword($savedAddress);
        }

        // 3. Khởi tạo query lấy danh sách quán ăn đang hoạt động
        $query = Shop::query()->where('status', 'active');

        // 4. Xử lý logic tìm kiếm (Search)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhereHas('details', function ($q2) use ($searchTerm) {
                      $q2->where('description', 'LIKE', '%' . $searchTerm . '%');
                  });
            });
        }

        // 5. Lọc theo danh mục (Filter)
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 6. Lọc theo khu vực đã lưu của khách hàng (?my_area=1) hoặc tham số ?area=...
        $areaFilterActive = false;
        $activeArea = null;
        if ($request->filled('area')) {
            $activeArea = trim((string) $request->area);
            $areaFilterActive = true;
        } elseif ($request->boolean('my_area') && $savedArea) {
            $activeArea = $savedArea;
            $areaFilterActive = true;
        }

        if ($activeArea) {
            $query->whereHas('details', function ($q) use ($activeArea) {
                $q->where('address', 'LIKE', '%' . $activeArea . '%');
            });
        }

        // 7. Lấy kết quả và phân trang (12 quán 1 trang)
        $shops = $query->with(['metrics', 'details'])->latest()->paginate(12)->withQueryString();

        // Gán rating thực tế
        $shops->getCollection()->transform(function ($shop) {
            $shop->rating = $shop->metrics->rating_avg ?? 0;
            $shop->total_reviews = $shop->metrics->total_reviews ?? 0;
            return $shop;
        });

        // 8. Gợi ý tìm kiếm nhanh cho combobox trang chủ
        $searchSuggestions = collect();
        foreach ($categories as $cat) {
            $searchSuggestions->push([
                'type' => 'cat',
                'title' => $cat->name,
                'meta' => 'Danh mục',
                'url' => route('home', ['category' => $cat->id]),
            ]);
        }
        $activeShopsQuery = Shop::query()
            ->where('status', 'active')
            ->with('category:id,name');
        if ($activeArea) {
            $activeShopsQuery->whereHas('details', function ($q) use ($activeArea) {
                $q->where('address', 'LIKE', '%' . $activeArea . '%');
            });
        }
        $activeShopsList = $activeShopsQuery
            ->orderBy('name')
            ->get(['id', 'name', 'category_id']);
        foreach ($activeShopsList as $s) {
            $searchSuggestions->push([
                'type' => 'shop',
                'title' => $s->name,
                'meta' => $s->category?->name ?? 'Quán ăn',
                'url' => route('shop.show', $s->id),
            ]);
        }

        // Truyền dữ liệu ra view
        return view('index', compact(
            'categories',
            'shops',
            'savedAddress',
            'savedArea',
            'areaFilterActive',
            'activeArea',
            'searchSuggestions'
        ));
    }

    private function extractAreaKeyword(?string $address): ?string
    {
        if (! $address) {
            return null;
        }

        if (preg_match('/(Quận\s+[^,]+|Huyện\s+[^,]+|Thị\s+xã\s+[^,]+|TP\.?\s*[^,]+|Thành\s+phố\s+[^,]+)/iu', $address, $matches)) {
            return trim($matches[1]);
        }

        $parts = array_values(array_filter(array_map('trim', explode(',', $address))));
        if (count($parts) >= 2) {
            return $parts[count($parts) - 2];
        }

        return $parts[0] ?? null;
    }
}
