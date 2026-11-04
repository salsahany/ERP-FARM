// Exact function from js_table.php
function parseCellDate(text) {
    if (!text) return null;
    text = text.replace(/<[^>]*>/g, '').trim();
    if (!text) return null;

    // 1. YYYY-MM-DD
    var m1 = text.match(/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})/);
    if (m1) {
        var y = m1[1];
        var m = ('0' + m1[2]).slice(-2);
        var d = ('0' + m1[3]).slice(-2);
        return { year: y, month: m, day: d, full: y + '-' + m + '-' + d };
    }

    // 2. DD-MM-YYYY
    var m2 = text.match(/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})/);
    if (m2) {
        var d = ('0' + m2[1]).slice(-2);
        var m = ('0' + m2[2]).slice(-2);
        var y = m2[3];
        return { year: y, month: m, day: d, full: y + '-' + m + '-' + d };
    }

    // 3. DD Mon YYYY (e.g. 15 Oct 2026, 01 Januari 2026)
    var m3 = text.match(/^(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})/);
    if (m3) {
        var d = ('0' + m3[1]).slice(-2);
        var monStr = m3[2].toLowerCase().substr(0, 3);
        var monthMap = {
            'jan': '01', 'feb': '02', 'mar': '03', 'apr': '04',
            'mei': '05', 'may': '05', 'jun': '06', 'jul': '07',
            'agu': '08', 'aug': '08', 'sep': '09', 'okt': '10',
            'oct': '10', 'nov': '11', 'des': '12', 'dec': '12'
        };
        var m = monthMap[monStr] || '01';
        var y = m3[3];
        return { year: y, month: m, day: d, full: y + '-' + m + '-' + d };
    }

    return null;
}

// Test cases
console.log("2026-10-21:", parseCellDate("2026-10-21"));
console.log("21 Oct 2026:", parseCellDate("21 Oct 2026"));
console.log("21-10-2026:", parseCellDate("21-10-2026"));
console.log("<strong>21-10-2026</strong>:", parseCellDate("<strong>21-10-2026</strong>"));
console.log("21-10-2026 14:30:", parseCellDate("21-10-2026 14:30"));
console.log("- (empty dash):", parseCellDate("-"));
console.log("2026-10-16:", parseCellDate("2026-10-16"));
