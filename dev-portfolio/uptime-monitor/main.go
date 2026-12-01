package main

import (
	"context"
	"encoding/json"
	"flag"
	"fmt"

	"net/http"
	"net/url"
	"os"
	"sync"
	"time"
)

type Result struct {
	URL       string `json:"url"`
	Status    int    `json:"status"`
	Up        bool   `json:"up"`
	LatencyMS int64  `json:"latency_ms"`
	Error     string `json:"error,omitempty"`
}

func check(ctx context.Context, client *http.Client, target string) Result {
	r := Result{URL: target}
	start := time.Now()
	u, err := url.Parse(target)
	if err != nil || u.Hostname() == "" || (u.Scheme != "http" && u.Scheme != "https") || u.User != nil {
		r.Error = "invalid HTTP(S) URL"
		return r
	}
	req, err := http.NewRequestWithContext(ctx, http.MethodGet, target, nil)
	if err != nil {
		r.Error = err.Error()
		return r
	}
	resp, err := client.Do(req)
	r.LatencyMS = time.Since(start).Milliseconds()
	if err != nil {
		r.Error = err.Error()
		return r
	}
	defer resp.Body.Close()
	r.Status = resp.StatusCode
	r.Up = r.Status >= 200 && r.Status < 400
	return r
}
func run(ctx context.Context, client *http.Client, targets []string, workers int) []Result {
	if workers < 1 {
		workers = 1
	}
	if workers > len(targets) {
		workers = len(targets)
	}
	results := make([]Result, len(targets))
	jobs := make(chan int)
	var wg sync.WaitGroup
	for w := 0; w < workers; w++ {
		wg.Add(1)
		go func() {
			defer wg.Done()
			for i := range jobs {
				results[i] = check(ctx, client, targets[i])
			}
		}()
	}
	for i := range targets {
		jobs <- i
	}
	close(jobs)
	wg.Wait()
	return results
}
func main() {
	workers := flag.Int("workers", 4, "parallel workers (1-32)")
	timeout := flag.Duration("timeout", 5*time.Second, "per-request timeout")
	flag.Parse()
	if *workers < 1 || *workers > 32 || *timeout <= 0 || len(flag.Args()) == 0 {
		fmt.Fprintln(os.Stderr, "Usage: uptime-monitor -workers 4 -timeout 5s https://your-service.example/health")
		os.Exit(2)
	}
	client := &http.Client{Timeout: *timeout, CheckRedirect: func(*http.Request, []*http.Request) error { return http.ErrUseLastResponse }}
	results := run(context.Background(), client, flag.Args(), *workers)
	enc := json.NewEncoder(os.Stdout)
	enc.SetIndent("", "  ")
	if err := enc.Encode(results); err != nil {
		fmt.Fprintln(os.Stderr, err)
		os.Exit(2)
	}
	for _, r := range results {
		if !r.Up {
			os.Exit(1)
		}
	}
}
