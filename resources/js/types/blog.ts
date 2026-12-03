export interface BlogArticle {
    id: number;
    title: string;
    slug: string;
    category: string;
    excerpt: string | null;
    featured_image: string;
    horizontal_thumbnail?: string | null;
    published_at: string | null;
}

export interface BlogPost extends BlogArticle {
    subtitle: string | null;
    content: string;
    gallery_images: string[] | null;
    tags: string[] | null;
    author_name: string;
    meta_title: string | null;
    meta_description: string | null;
}

export interface BlogPagination {
    data: BlogArticle[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    next_page_url: string | null;
    links: Array<{ url: string | null; label: string; active: boolean }>;
}
