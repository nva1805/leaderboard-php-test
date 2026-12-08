<?php

namespace Leaderboard;

final class Text
{
    public const LANGUAGE = 'vi';
    public const TITLE = 'Bảng xếp hạng tháng';
    public const PERIODS_LABEL = 'Chọn kỳ xếp hạng';
    public const JAVASCRIPT_REQUIRED = 'Bật JavaScript để tải bảng xếp hạng.';
    public const RESULTS_LABEL = 'Kết quả xếp hạng';
    public const RANK_ROWS_LABEL = 'Thứ hạng và điểm người tham gia';
    public const EMPTY_BOARD = 'Kỳ này chưa có người tham gia.';
    public const PERSONAL_HEADING = 'Hạng của tôi';
    public const PERSONAL_EMPTY = 'Bạn chưa có hạng trong kỳ này.';
    public const RANK_LABEL = 'Hạng';
    public const ACCOUNT_LABEL = 'Tài khoản';
    public const POINTS_LABEL = 'Điểm';
    public const PAGINATION_LABEL = 'Phân trang bảng xếp hạng';

    public const METHOD_NOT_ALLOWED = 'Phương thức này không được hỗ trợ.';
    public const POSITIVE_INTEGER_REQUIRED = 'Tham số %s phải là số nguyên dương.';
    public const PERIOD_NOT_FOUND = 'Không tìm thấy kỳ xếp hạng.';
    public const DATA_UNAVAILABLE = 'Không thể tải dữ liệu. Vui lòng thử lại.';

    public const DATABASE_CONFIG_UNREADABLE = 'Unable to read database configuration.';
    public const DATABASE_CONFIG_INCOMPLETE = 'DB_HOST, DB_NAME and DB_USER are required.';
}
