export interface Article {
    id: number;
    title: string;
    subtitle?: string | null;
    slug: string;
    category: string;
    excerpt: string;
    featured_image: string;
    author_name: string;
    published_at: string;
    meta_title?: string | null;
    meta_description?: string | null;
}

export interface ArticlePage {
    data: Article[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    next_page_url: string | null;
}

export interface RoomTile {
    label: string;
    filter: string;
    image: string;
}
