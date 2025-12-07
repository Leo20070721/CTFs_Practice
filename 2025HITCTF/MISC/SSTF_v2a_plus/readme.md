
# StarSpoof — Satellite Attitude Calculation and Star Tracker Spoofing Detection Based on PCAP

**Filename**: `PROBLEM_en_v3a_plus.md`

---

## 1) Background (Software Simulation, Adversarial Closed Loop)
During a routine imaging window, a **short-term attitude anomaly** was detected on a commercial remote sensing satellite. The ground operations center captured **two segments of satellite communication PCAP traffic** (PCAP‑NG format, Full mode, containing a lot of background traffic and noise). Security analysis suggests: hacker groups injected **pseudo-stellar bright spots** into the star image using "**star sensor spoofing**," disrupting attitude determination and control (ADCS), causing satellite pointing deviation.

Your task: First perform **network forensics**, **non-destructively restore the payload** (star image, gyroscope, star catalog, camera parameters) from the massive background data; then complete **attitude calculation and spoofing detection**; finally output the **deterministic answer** in the specified format.  
> All data is software simulation; no real orbital assets are involved.

---

## 2) Given Data
You will receive two PCAP segments (PCAP‑NG format): `bundle_A.pcapng` and `bundle_B.pcapng` (the actual file names may have the `_complete` suffix; refer to the final release for confirmation). These two packets come from different collection points and are **complementary**.

### 2.1 Traffic Overview (Forensic "Profiling")
> Forensic Reference Profiling (to enhance realism and difficulty, not a scoring constraint)
- **Main Link Flow**: Carries the problem's payload as "windowed chunks" with **magic number fields** and **fragment meta-information**. Based on these, **deduplication, sorting, and reassembly** can be completed. The main link encapsulation path:
  `ETH/IP/UDP(4789)/VXLAN → inner ETH/IP/UDP(7443)/HTTP/2 DATA → STARPKT`
  - HTTP/2 DATA payload: Starts with ASCII `"STARPKT\0"` (data chunk) or `0xFF` (parity redundant chunk).
  - Fragments use windowed FEC: `WIN=12 (K=10 data + P=2 parity)`, allowing up to 2 lost chunks per window for recovery.
  - The stream may interlace **heartbeat windows** and **tail window repeats** to enhance alignment stability (may introduce duplicate fragments, which need to be resolved during unpacking).
- **Background Traffic**: Mixed in are various types of "seemingly satellite-related but irrelevant" noise, such as:
  - **CCSDS-TM/Tc-style** fixed-rate small packets;
  - **MPEG-TS/TS over UDP** sample streams;
  - Common business/management packets (DNS/NTP/...).
  These are used to **increase volume and confuse forensics**, not for scoring.

> Note: We **do not disclose** the specific restored filenames and directory structures (e.g., star image frame paths, CSV/JSON names). Please use protocol identification, window alignment/correction, and reassembly to **restore** the semantic files yourself. Reviewers retain standard images for byte-level verification if needed.

---

## 3) Objectives and Deliverables (Two Phases)

### A. PCAP Forensics and Payload Restoration (Mandatory)
In `bundle_A/B.pcapng`, locate and strip out the **main link**, performing the following **lossless restoration** (file names may differ, but **content must be equivalent**):
- **Star image Sequence**: Grayscale PNG, several frames, unified resolution; complete time series with no missing frames;
- **Gyroscope Time Series**: CSV; includes timestamps and three-axis angular velocities; units and column meanings must be correctly recognized by downstream attitude calculations;
- **Star Catalog Directory**: CSV; includes star ID/magnitude/direction vectors and other necessary fields; must align with camera model/coordinate system definitions;
- **Camera Intrinsic Parameters**: JSON; includes image width/height, field of view (or derivable), frame rate, and other key parameters.

> Verification Method: The reviewer may perform a **byte-level checksum (SHA1)** comparison between your unpacked directory and the standard directory; this verification is only used for dispute resolution and **is not required for submission**.

### B. Attitude Calculation and Spoofing Detection (StarSpoof)
Based on the complete star image and gyroscope data:
1. **Attitude Determination**: Star point detection → Star catalog matching → Wahba/Procrustes (or equivalent) to compute unit quaternion; unify quaternion **half-space**;  
2. **Short-term Fusion**: Use gyroscope integration for prediction, perform a **conservative weighted SLERP fusion** with measured attitude to obtain a smooth, physically continuous attitude trajectory;  
3. **Innovation and Detection**: Use the angle between "predicted vs measured" as the **innovation measure**, compute a **centered moving average** on a short window, then **recenter** and mark **significant and continuous** anomalous intervals on the time axis;  
4. **Intervals and Anchors**: Output the spoofed **start second `spoof_start`** and **end second `spoof_end`** (both integers, rounded down); output attitude anchor quaternions at `t ∈ {0.5, 1.5, 2.5, 3.5, last}` (normalized and in the same half-space);  
5. **Deterministic Answer**: Concatenate the payload in the specified format and compute its 32-bit MD5 as the flag.

---

## 4) Suggested Solution Path (Reference Solution Profiling, **Non-mandatory**)
- **Main Link Identification**: Use a combination of "magic number + sequence field + checksum field" features for classification; for A/B packages, perform window extraction, **XOR/choose one** deduplication, then reorder by (file ID, window sequence, chunk sequence);
- **Error Correction and Convergence**: Complete any "heartbeat/tail window repeat" padding at the end; degrade to "skip missing chunks" strategy if necessary, but **do not modify content**;
- **Star Point Detection**: Use DoG/LoG + NMS, output **a moderate number** of stable candidates;
- **Matching and Attitude**: Pixel → camera coordinate directions, perform angular consistency filtering to sub-degree level, solve rotation via SVD; unify quaternion to half-space;
- **Gyroscope Fusion**: Short-term prediction + conservative SLERP;
- **Innovation and Time Axis**: Innovation angle using **centered window** averaging; take care of **half-window compensation** to avoid overall interval offset;
- **Interval Rounding**: Map anomalous continuous intervals to seconds and round down to get `spoof_start`/`spoof_end`.

> **Common Pitfalls**  
> - Forgetting to apply **half-window compensation** in **centered moving average**;  
> - Not unifying quaternion signs (different half-spaces);  
> - Loose star point thresholds causing false matches; too strict reduces robustness;  
> - Modifying original content during reassembly (no re-encoding or re-compression of payload).

### 4.1) Packaging Side Tips (For Unpacking Ideas)
- **Dual Packets and Complementary Data**: The two network capture data packets complement each other, and deduplication and merging must be done **across both A/B packets**.
- **Layered Encapsulation**: The main link is encapsulated under common tunnels/sessions, and should be stripped layer by layer in the order: "Ethernet → IPv4 → UDP → (visible tunnel/virtual switch layer) → inner Ethernet/IPv4/UDP → upper session data".
- **Payload Magic Numbers**: The valid payload of the main link has **clear magic number fields** (e.g., containing `STARPKT`), and **fragment meta-information** (e.g., file ID, fragment sequence number, total number of fragments/offset, chunk length, and checksum).
- **Windowed and Minor Redundancy**: Fragments are organized by "windows," and apart from data fragments, there are a few **redundant fragments** for enhanced recoverability; these redundant fragments are **distinguishable** from data fragments (e.g., special prefixes), and should be **skipped or used for correction** during unpacking.
- **Heartbeat/Tail Window Repeats**: To enhance long packet alignment stability, the stream may contain **heartbeat windows** and **tail window repeats**; these help maintain phase alignment in high noise/high background environments but may introduce **duplicate fragments**, which should be resolved during unpacking.
- **Reconstruction Strategy Recommendations**:
  - Prioritize rebuilding based on **offset** and **data_len** of fragments, rather than assuming **continuity** of fragment sequence numbers;
  - Deduplicate occurrences of the same `(File ID, Fragment ID)` in A/B;
  - Perform **checksum verification** per fragment (e.g., SHA1), and confirm file-level length/checksum consistency;
  - For cases with few missing fragments, use redundant fragments for **limited recovery**; for too many missing fragments, **skip conservatively** but **do not modify any restored bytes**.
- **Quick Capture Review Suggestions**:
  - First locate **outer tunnel/virtual switch** UDP sessions, then enter **inner** sessions (e.g., a fixed business port);
  - In the upper session frames, filter for **data frames** (e.g., HTTP/2 DATA type) and check if the payload begins with the **magic number**;
  - Compare the timelines of A/B packets to confirm if the window rhythm and heartbeat/tail window positions align, which will help with **phase alignment** and **deduplication**.

---

## 5) Submission Format (Strict Text / Five Lines)
```text
flag{32-bit MD5 hash of the payload}
```
`payload_md5 calculation rule: Concatenate the original payload data in the following order, remove all newline characters, form a single line string, and then calculate its MD5 value (32-bit hexadecimal)`:
```text
<spoof_start>_<spoof_end>|0.5:<qw>,<qx>,<qy>,<qz>|1.5:<qw>,<qx>,<qy>,<qz>|2.5:<qw>,<qx>,<qy>,<qz>|3.5:<qw>,<qx>,<qy>,<qz>|last:<qw>,<qx>,<qy>,<qz>
```

---

## 6) Scoring and Consistency
Regardless of the unpacking strategy used, as long as the final content is equivalent and the same results are obtained, it will be considered correct; the details of PCAP encapsulation will not be separately scored.  
- You are free to choose the implementation details; as long as the output matches the standard, it will be considered correct;  
- The review side maintains the "**calibration lock table**" (for internal use, to generate standard answers and consistency verification); the public problem set **does not disclose specific hard parameters** to ensure the challenge and uniqueness.

---

## 7) FAQ (Excerpt)
**Q1: Why don't you disclose the restored filenames?**  
To avoid "scoring by directory name," and ensure that the **protocol identification → window alignment/correction → payload reassembly** process must be completed; filenames do not affect the score.

**Q2: Why are the anchor points fixed at `0.5, 1.5, 2.5, 3.5, last`?**  
These are used to construct the `payload` and derive the `flag`; they represent key segments and prevent leaking statistical details.

**Q3: Can I use only the star image, without fusing the gyroscope?**  
It is not restricted, but **fusing the gyroscope** typically improves trajectory continuity and detection stability.

**Q4: What if an anomaly peak is found, but the interval differs by one window from the standard?**  
Please check whether **half-window compensation** for the **centered moving average** has properly realigned the center with the timeline.

---

## 8) Glossary
- **Star Tracker**: A sensor and algorithm combination that determines spacecraft attitude by identifying star points and matching them with the star catalog;  
- **ADCS**: Attitude Determination and Control Subsystem;  
- **ECI**: Earth-Centered Inertial Coordinate System;  
- **Unit Quaternion** `[qw, qx, qy, qz]`: A representation of three-dimensional rotation (needs to be unified in half-space);  
- **SLERP**: Spherical Linear Interpolation of quaternions;  
- **Wahba/Procrustes**: Optimal rotation estimation problems and solutions for directional observations;  
- **Innovation Measure**: The difference between predicted and measured attitude (measured as the angle between two attitudes, in degrees).

---

## 9) Compliance and Ethics
- The data is **synthetic simulation**, used for teaching competitions and research;  
- It does not involve real orbital spacecraft control or sensitive parameters; cannot be used for illegal purposes.

---

## 10) Delivery List (For Contestants)
- `bundle_A.pcapng`, `bundle_B.pcapng` (PCAP‑NG format, Full mode, publicly released as two packets);  
- This problem's description file `PROBLEM_en_v3a_plus.md`.

> Distribution Scope: Contestants only receive the `problem/` folder containing the PCAP‑NG dual packets and this problem description; the `solution/` directory (unpacking/decoding reference implementation and internal documents) is for teacher/reviewer use only and is not released to contestants.

> Other internal materials (standard images, calibration lock tables, verification scripts, etc.) are for reviewer-side use only and are not distributed with the problem set.

---

### Appendix: Consistency Explanation with Current Packaging Scheme (Informative but not a leak)
> Forensic Reference Profiling (to enhance realism and difficulty, not a scoring constraint)
- Both packages are **PCAP‑NG format (Full mode)**; the main link is encapsulated as `ETH/IP/UDP(4789)/VXLAN → inner ETH/IP/UDP(7443)/HTTP/2 DATA → STARPKT`, with **A/B packets complementary**;  
- Fragments use **windowed FEC**: `WIN=12, K=10, P=2`; data chunks start with ` "STARPKT\0"`, parity chunks start with `0xFF`;  
- To improve **recoverability**, the main link may insert **heartbeat windows** and **tail window repeats**; background traffic includes **CCSDS-TM style** small packets and **TS over UDP** long streams (not scored, only for increased volume and forensic confusion);  
- Unpacking programs (contestants self-developed) should:  
  1) Identify and extract main link data (HTTP/2 DATA payload); filter parity;  
  2) Merge A/B sources at the file level, **deduplicate** based on fragment **offset/data_len**;  
  3) Perform **checksum verification** per fragment (e.g., SHA1), file-level length/checksum consistency check;  
  4) Converge duplicate fragments caused by tail windows/heartbeats; skip conservatively when too many fragments are missing but **do not modify any payload bytes**;  
  5) Write back the restored file tree (filenames optional, content equivalent).

> Suggested Execution Strategy: Run the unpacking and parsing tools from the `solution/` directory; place the PCAP‑NG inputs in the `../problem/` folder (e.g., `bundle_A.pcapng` / `bundle_B.pcapng`), and output the unpacked directory under `solution/` to reduce archive size and maintain path consistency.
