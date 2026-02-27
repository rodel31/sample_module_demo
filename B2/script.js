function numDecodings(s) {
    const MOD = 1000000007;
    const n = s.length;
    let dp = new Array(n + 1).fill(0);
    dp[0] = 1;
    for (let i = 1; i <= n; ++i) {
        if (s[i-1] !== '*') {
            if (s[i-1] !== '0') dp[i] = dp[i-1];
        } else dp[i] = 9 * dp[i-1];
        // Double digit
        if (i >= 2) {
            const prev = s[i-2], curr = s[i-1];
            let ways = 0;
            if (prev === '*') {
                if (curr === '*') ways = 15;
                else if (curr >= '1' && curr <= '6') ways = 2;
            } else if (curr === '*') {
                if (prev === '1') ways = 9;
                else if (prev === '2') ways = 6;
            } else if (prev + curr >= '10' && prev + curr <= '26') ways = 1;
            dp[i] = (dp[i] + ways * dp[i-2]) % MOD;
        }
    }
    return dp[n];
}
// Test: numDecodings('*1') === 11
