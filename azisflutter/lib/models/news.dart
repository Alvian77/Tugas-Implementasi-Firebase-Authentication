class News {
  final int id;
  final String title;
  final String category;
  final String source;
  final String? image;
  final String? ticker;
  final String? tickerChange;
  final DateTime publishedAt;
  final String content;
  final int commentsCount;

  News({
    required this.id,
    required this.title,
    required this.category,
    required this.source,
    this.image,
    this.ticker,
    this.tickerChange,
    required this.publishedAt,
    required this.content,
    this.commentsCount = 0,
  });

  factory News.fromJson(Map<String, dynamic> json) {
    return News(
      id: json['id'] is String ? int.parse(json['id']) : json['id'],
      title: json['title'],
      category: json['category'],
      source: json['source'],
      image: json['image'],
      ticker: json['ticker'],
      tickerChange: json['ticker_change'],
      publishedAt: DateTime.parse(json['published_at']),
      content: json['content'],
      commentsCount: json['comments_count'] is String 
          ? int.parse(json['comments_count']) 
          : (json['comments_count'] ?? 0),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'title': title,
      'category': category,
      'source': source,
      'image': image,
      'ticker': ticker,
      'ticker_change': tickerChange,
      'published_at': publishedAt.toIso8601String(),
      'content': content,
      'comments_count': commentsCount,
    };
  }
}
