package main

import (
	"context"
	"net/http"
	"net/http/httptest"
	"sync/atomic"
	"testing"
	"time"
)

func TestCheck(t *testing.T) {
	s := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		if r.URL.Path == "/bad" {
			w.WriteHeader(503)
			return
		}
		w.WriteHeader(204)
	}))
	defer s.Close()
	rs := run(context.Background(), s.Client(), []string{s.URL, s.URL + "/bad", "file:///tmp/a"}, 2)
	if !rs[0].Up || rs[0].Status != 204 || rs[1].Up || rs[1].Status != 503 || rs[2].Error == "" {
		t.Fatalf("unexpected %+v", rs)
	}
}
func TestTimeout(t *testing.T) {
	s := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) { time.Sleep(100 * time.Millisecond) }))
	defer s.Close()
	r := check(context.Background(), &http.Client{Timeout: 10 * time.Millisecond}, s.URL)
	if r.Up || r.Error == "" {
		t.Fatal(r)
	}
}
func TestConcurrent(t *testing.T) {
	var active, peak atomic.Int32
	s := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		n := active.Add(1)
		defer active.Add(-1)
		for {
			old := peak.Load()
			if n <= old || peak.CompareAndSwap(old, n) {
				break
			}
		}
		time.Sleep(50 * time.Millisecond)
	}))
	defer s.Close()
	rs := run(context.Background(), s.Client(), []string{s.URL, s.URL, s.URL, s.URL}, 2)
	for _, r := range rs {
		if !r.Up {
			t.Fatal(r)
		}
	}
	if peak.Load() != 2 {
		t.Fatalf("peak %d", peak.Load())
	}
}
