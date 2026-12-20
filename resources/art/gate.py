# The opening gate, modelled and lit for Cycles.
# blender -b --factory-startup -P gate.py -- out photo.png font.woff2 wide|tall width samples frames
import bpy, bmesh, sys, math, re
from math import pi, sin, cos, sqrt
from mathutils import Vector
out, photo, fontfile, shape, width, spp, frames = sys.argv[sys.argv.index('--')+1:]
width, spp = int(width), int(spp)
FPS, WALK, LAST = 30, 98, 134
for o in list(bpy.data.objects): bpy.data.objects.remove(o)
sc = bpy.context.scene; col = sc.collection

# ---------- materials
def mat(name, color, metal=0, rough=.5, coat=0, emit=0, build=None):
    m = bpy.data.materials.new(name); m.use_nodes = True
    n, l = m.node_tree.nodes, m.node_tree.links; b = n['Principled BSDF']
    b.inputs['Base Color'].default_value = (*color, 1); b.inputs['Metallic'].default_value = metal
    b.inputs['Roughness'].default_value = rough; b.inputs['Coat Weight'].default_value = coat; b.inputs['Coat Roughness'].default_value = .08
    if emit: b.inputs['Emission Color'].default_value = (*color, 1); b.inputs['Emission Strength'].default_value = emit
    if build: build(n, l, b)
    return m
def node(n, t, **inp):
    x = n.new(t)
    for k, v in inp.items(): x.inputs[k.replace('_', ' ')].default_value = v
    return x
def ramp(n, stops):
    r = n.new('ShaderNodeValToRGB'); e = r.color_ramp.elements
    e[0].position, e[0].color = stops[0][0], (*stops[0][1], 1); e[1].position, e[1].color = stops[-1][0], (*stops[-1][1], 1)
    for p, c in stops[1:-1]: q = e.new(p); q.color = (*c, 1)
    return r
def worn(lo, hi, scale=3, bump=.04, fine=90):
    def f(n, l, b):
        c = n.new('ShaderNodeTexCoord'); a = node(n, 'ShaderNodeTexNoise', Scale=scale, Detail=6)
        r = ramp(n, [(.3, (lo,)*3), (.7, (hi,)*3)]); l.new(c.outputs['Object'], a.inputs['Vector']); l.new(a.outputs[0], r.inputs[0]); l.new(r.outputs[0], b.inputs['Roughness'])
        k = node(n, 'ShaderNodeTexNoise', Scale=fine, Detail=3); bp = node(n, 'ShaderNodeBump', Strength=bump, Distance=.01)
        l.new(c.outputs['Object'], k.inputs['Vector']); l.new(k.outputs[0], bp.inputs['Height']); l.new(bp.outputs[0], b.inputs['Normal'])
    return f
def marble(base, mid, vein, scale, rough, tiles=0):
    def f(n, l, b):
        c = n.new('ShaderNodeTexCoord'); w = node(n, 'ShaderNodeTexNoise', Scale=scale, Detail=9, Distortion=1.6); l.new(c.outputs['Object'], w.inputs['Vector'])
        r = ramp(n, [(.36, base), (.485, mid), (.5, vein), (.515, mid), (.66, base)]); l.new(w.outputs[0], r.inputs[0]); l.new(r.outputs[0], b.inputs['Base Color'])
        b.inputs['Roughness'].default_value = rough
        if tiles:
            t = node(n, 'ShaderNodeTexBrick', Scale=1, Mortar_Size=.004, Brick_Width=tiles, Row_Height=tiles); t.offset = 0
            t.inputs['Color1'].default_value = t.inputs['Color2'].default_value = (1, 1, 1, 1); t.inputs['Mortar'].default_value = (0, 0, 0, 1)
            bp = node(n, 'ShaderNodeBump', Strength=.6, Distance=.004); l.new(c.outputs['Object'], t.inputs['Vector']); l.new(t.outputs[0], bp.inputs['Height']); l.new(bp.outputs[0], b.inputs['Normal'])
    return f
gold = mat('gold', (.98, .66, .26), 1, .25, build=worn(.2, .36, 3, .025))
goldDark = mat('gold dark', (.62, .37, .12), 1, .42, build=worn(.32, .55, 5, .12, 60))
goldBright = mat('gold bright', (1, .76, .38), 1, .14, build=worn(.1, .2, 4, .02))
navy = mat('navy enamel', (.008, .022, .085), 0, .3, 1)
stone = mat('stone', (.7, .6, .46), build=marble((.66, .57, .44), (.62, .52, .39), (.50, .39, .26), 1.1, .3))
wall = mat('wall', (.02, .04, .12), build=marble((.011, .025, .085), (.014, .030, .10), (.075, .062, .05), .42, .34))
floor = mat('floor', (.02, .03, .06), build=marble((.010, .016, .042), (.014, .021, .05), (.07, .06, .045), .5, .09, 1.25))
letters = mat('letters', (1, .76, .38), 1, .24); letters.node_tree.nodes['Principled BSDF'].inputs['Emission Color'].default_value = (1, .62, .25, 1); letters.node_tree.nodes['Principled BSDF'].inputs['Emission Strength'].default_value = .35
glass = mat('lamp', (1, .62, .26), emit=9)

# ---------- shapes
def put(o, name, m, parent=None, y=0):
    o.name = name; col.objects.link(o); o.location.y = y; o.rotation_euler.x = pi/2
    if m: o.data.materials.append(m)
    if parent: o.parent = parent; o.location.x -= parent.location.x
    for p in getattr(o.data, 'polygons', []): p.use_smooth = True
    return o
def flat(name, loops, depth, front, m, parent=None, bevel=.006, res=3):
    "A solid cut from outlines (inner outlines are holes); `front` is how far its face stands toward the viewer."
    c = bpy.data.curves.new(name, 'CURVE'); c.dimensions = '2D'; c.fill_mode = 'BOTH'; bevel = min(bevel, depth*.45)
    c.extrude = depth/2 - bevel; c.bevel_depth = bevel; c.bevel_resolution = res; c.offset = -bevel
    for pts in loops:
        s = c.splines.new('POLY'); s.points.add(len(pts)-1); s.use_cyclic_u = True
        for p, q in zip(s.points, pts): p.co = (q[0], q[1], 0, 1)
    return put(bpy.data.objects.new(name, c), name, m, parent, -(front - depth/2))
def bead(name, pts, r, front, m, parent=None, closed=True):
    c = bpy.data.curves.new(name, 'CURVE'); c.dimensions = '3D'; c.bevel_depth = r; c.bevel_resolution = 5; c.use_fill_caps = True
    s = c.splines.new('POLY'); s.points.add(len(pts)-1); s.use_cyclic_u = closed
    for p, q in zip(s.points, pts): p.co = (q[0], q[1], 0, 1)
    s.use_smooth = True
    return put(bpy.data.objects.new(name, c), name, m, parent, -front)
def ball(x, z, r, front, m, parent=None, squash=.6):
    me = bpy.data.meshes.new('stud'); b = bmesh.new(); bmesh.ops.create_uvsphere(b, u_segments=20, v_segments=12, radius=r); b.to_mesh(me); b.free()
    o = put(bpy.data.objects.new('stud', me), 'stud', m, parent, -front); o.location.x += x; o.location.z = z; o.scale.z = squash; return o
def lathe(x, y, profile, m, seg=64):
    me = bpy.data.meshes.new('lathe'); v = [(r*cos(2*pi*i/seg), r*sin(2*pi*i/seg), z) for r, z in profile for i in range(seg)]
    f = [(j*seg+i, j*seg+(i+1)%seg, (j+1)*seg+(i+1)%seg, (j+1)*seg+i) for j in range(len(profile)-1) for i in range(seg)]
    me.from_pydata(v, [], f); me.polygons.foreach_set('use_smooth', [True]*len(f)); me.set_sharp_from_angle(angle=.7)
    o = bpy.data.objects.new('lathe', me); o.location = (x, y, 0); me.materials.append(m); col.objects.link(o); return o
def arc(cx, cz, r, a, b, n=48): return [(cx+r*cos(a+(b-a)*i/n), cz+r*sin(a+(b-a)*i/n)) for i in range(n+1)]
SP = 2.7
def arch(r, base=0): return [(-r, base)] + arc(0, SP, r, pi, 0, 96) + [(r, base)]
def band(a, b, base=0): return [arch(b, base) + arch(a, base)[::-1]]
def half(o, side):
    "The part of a centred object that belongs to one leaf."
    me = bpy.data.meshes.new_from_object(o.evaluated_get(bpy.context.evaluated_depsgraph_get())); b = bmesh.new(); b.from_mesh(me)
    g = b.verts[:]+b.edges[:]+b.faces[:]; r = bmesh.ops.bisect_plane(b, geom=g, plane_co=(side*.004, 0, 0), plane_no=(-side, 0, 0), clear_outer=True)
    bmesh.ops.holes_fill(b, edges=[e for e in r['geom_cut'] if isinstance(e, bmesh.types.BMEdge)]); b.to_mesh(me); b.free(); return me

# ---------- the mark, read from its own drawing
def mark():
    paths = re.findall(r' d="([^"]+)"', open('resources/views/components/site/mark.blade.php').read()); done = []
    for d in paths:
        t = re.findall(r'[MLHVACZ]|-?[\d.]+', d); i = 0; p = (0, 0); pts = []
        while i < len(t):
            if t[i].isalpha(): c = t[i]; i += 1
            if c == 'Z': continue
            k = {'M': 2, 'L': 2, 'H': 1, 'V': 1, 'C': 6, 'A': 7}[c]; a = list(map(float, t[i:i+k])); i += k
            if c in 'ML': p = (a[0], a[1]); pts.append(p)
            elif c == 'H': p = (a[0], p[1]); pts.append(p)
            elif c == 'V': p = (p[0], a[0]); pts.append(p)
            elif c == 'C':
                q = [p, a[0:2], a[2:4], a[4:6]]
                for s in range(1, 13):
                    s /= 12; w = ((1-s)**3, 3*s*(1-s)**2, 3*s*s*(1-s), s**3); pts.append((sum(w[j]*q[j][0] for j in range(4)), sum(w[j]*q[j][1] for j in range(4))))
                p = tuple(a[4:6])
            else:
                r, big, sweep, e = a[0], a[3], a[4], (a[5], a[6]); dx, dy = (p[0]-e[0])/2, (p[1]-e[1])/2
                h = sqrt(max(0, (r*r-dx*dx-dy*dy)/(dx*dx+dy*dy))) * (1 if big != sweep else -1)
                cx, cy = h*dy+(p[0]+e[0])/2, -h*dx+(p[1]+e[1])/2; a0, a1 = math.atan2(p[1]-cy, p[0]-cx), math.atan2(e[1]-cy, e[0]-cx)
                if sweep and a1 < a0: a1 += 2*pi
                if not sweep and a1 > a0: a1 -= 2*pi
                pts += arc(cx, cy, r, a0, a1, 40)[1:]; p = e
        k = .60/688; done.append([((x-516)*k, (354-y)*k+ZS) for x, y in pts])
    return done

# ---------- doors
ZS = 1.78  # seal height
seal = [flat('seal', [arc(0, ZS, .43, 0, 2*pi, 96)[:-1]], .05, .085, gold, bevel=.018), flat('field', [arc(0, ZS, .355, 0, 2*pi, 96)[:-1]], .02, .094, navy, bevel=.003),
        bead('ring', arc(0, ZS, .375, 0, 2*pi, 96)[:-1], .016, .092, goldBright), bead('ring', arc(0, ZS, .43, 0, 2*pi, 96)[:-1], .013, .07, goldBright)] + [flat('mark', [p], .035, .122, letters, bevel=.007) for p in mark()]
bpy.context.view_layer.update()
hinges = []
for side in (-1, 1):
    h = bpy.data.objects.new('hinge', None); h.location.x = side*1.195; col.objects.link(h); hinges.append(h)
    X = lambda pts: [(side*-x, z) for x, z in pts]     # drawn for the left leaf (x < 0), mirrored for the right
    xs = lambda x: side*-x
    R = 1.19; edge = math.acos(.006/R)
    outline = X([(-R, .012)] + arc(0, SP, R, pi, edge, 40) + [(-.006, .012)]) if 0 else X([(-R, .012)] + arc(0, SP, R, pi, pi/2+.005, 48) + [(-.006, .012)])
    RO = 1.02; fan = [(-RO, 2.06)] + arc(0, SP, RO, pi, math.acos(-.13/RO), 40) + [(-.13, 2.06)]
    PX = -.585; panel = [(PX-.43, .24)] + arc(PX, .98, .43, pi, 0, 40) + [(PX+.43, .24)]
    flat('leaf', [outline, X(fan), X(panel)], .085, .042, gold, h, .008)
    for r, f in ((.020, .046), (.009, .058)): bead('fan edge', X(fan), r, f, goldBright, h); bead('panel edge', X(panel), r, f, goldBright, h)
    inner = [(PX-.36, .31)] + arc(PX, .98, .36, pi, 0, 40) + [(PX+.36, .31)]
    flat('panel back', [X(panel)], .02, -.005, goldDark, h, .002); flat('panel field', [X(inner)], .03, .022, navy, h, .012); bead('panel line', X(inner), .008, .022, goldBright, h)
    star = [(PX+(.21 if i % 2 == 0 else .095)*cos(pi/8*i+pi/2), .83+(.21 if i % 2 == 0 else .095)*sin(pi/8*i+pi/2)) for i in range(16)]
    flat('star', [X(star)], .035, .045, gold, h, .012); bead('star ring', X(arc(PX, .83, .25, 0, 2*pi, 64)[:-1]), .008, .026, goldBright, h); ball(xs(PX), .83, .05, .045, goldBright, h)
    # jaali: eight-point lattice, thinner than the leaf so its ends sit inside the frame
    inside = lambda x, z: -1.1 < x < -.06 and z > 2.0 and (z < SP or x*x+(z-SP)**2 < 1.1**2)
    step = .175; c = bpy.data.curves.new('jaali', 'CURVE'); c.dimensions = '3D'; c.bevel_depth = .0105; c.bevel_resolution = 3
    def run(pts, closed=False):
        s = c.splines.new('POLY'); s.points.add(len(pts)-1); s.use_cyclic_u = closed
        for p, q in zip(s.points, pts): p.co = (xs(q[0]), q[1], 0, 1)
    for i in range(-8, 1):
        for j in range(0, 12):
            x, z = (i+.5)*step*.98, 2.0+j*step
            if not inside(x, z): continue
            s = step/2
            run([(x+s*1.0*(1 if k % 2 == 0 else .52)*cos(pi/8*k), z+s*1.0*(1 if k % 2 == 0 else .52)*sin(pi/8*k)) for k in range(16)], True)
            for a, b in ((s, s), (s, -s), (-s, s), (-s, -s)): run([(x+a, z+b), (x+a*.42, z+b*.42)])
            for a, b in ((s, s), (-s, s)): run([(x+a-.03, z+b), (x+a, z+b+.03), (x+a+.03, z+b), (x+a, z+b-.03)], True)
    put(bpy.data.objects.new('jaali', c), 'jaali', gold, h, -.012)
    for z in (1.52, 1.98): bead('rail', X([(-1.12, z), (-.36, z)]), .014, .045, goldBright, h, False)
    for x in (-1.04, -.90, -.76, -.62): ball(xs(x), 1.75, .030, .045, goldBright, h)
    for x in (-1.08, -.92, -.75, -.585, -.42, -.25, -.1): ball(xs(x), .12, .022, .045, goldBright, h)
    for k in range(9):
        a = pi-(pi/2-.13)*k/8; ball(xs(1.105*cos(a)), SP+1.105*sin(a), .019, .045, goldBright, h)
    for z in (.35, .65, .95, 1.25, 2.25, 2.5): ball(xs(-1.105), z, .019, .045, goldBright, h)
    g = bead('handle', X([(-.075, .55), (-.075, 1.22)]), .019, .115, goldBright, h, False)
    for z in (.6, 1.17): ball(xs(-.075), z, .03, .08, goldBright, h, 1.6)
    for s in seal:
        put(bpy.data.objects.new('seal half', half(s, side)), 'seal half', None, h, s.location.y)
for s in seal: bpy.data.objects.remove(s)

# ---------- surround, wall, floor
flat('wall', [[(-14, 0), (-14, 9), (14, 9), (14, 0)] + [(1.3, 0)] + arch(1.3)[::-1][1:-1] + [(-1.3, 0)]], .5, .42, wall, bevel=.002)
flat('reveal', band(1.2, 1.32), .62, .46, stone, bevel=.01); flat('step 1', band(1.2, 1.44), .12, .50, stone, bevel=.02); flat('step 2', band(1.40, 1.64), .16, .56, stone, bevel=.03)
for r, w, f in ((1.205, .016, .50), (1.42, .022, .515), (1.64, .018, .55)): bead('trim', arch(r), w, f, goldBright, None, False)
flat('keystone', [[(-.13, SP+1.14), (-.2, SP+1.74), (.2, SP+1.74), (.13, SP+1.14)]], .2, .64, gold, bevel=.02)
flat('key star', [[((.12 if i % 2 == 0 else .045)*cos(pi/4*i+pi/2), SP+1.45+(.12 if i % 2 == 0 else .045)*sin(pi/4*i+pi/2)) for i in range(8)]], .03, .665, navy, bevel=.005)
for x in (-2.12, 2.12):
    lathe(x, -.72, [(.0, 0), (.30, 0), (.30, .16), (.26, .18), (.275, .23), (.26, .28), (.225, .30), (.21, .34)], gold)
    lathe(x, -.72, [(.195, .33), (.2, 1.2), (.19, 2.2), (.172, 3.02)], stone)
    lathe(x, -.72, [(.17, 3.0), (.2, 3.02), (.2, 3.06), (.175, 3.08), (.19, 3.2), (.27, 3.34), (.29, 3.36), (.29, 3.44), (.0, 3.44)], gold)
    ball(x, 3.58, .15, .72, goldBright, None, 1)
for x in (-3.5, 3.5):   # lanterns
    lathe(x, -.62, [(0, 2.05), (.05, 2.1), (.13, 2.2), (.15, 2.22), (.15, 2.26), (.1, 2.27)], gold); lathe(x, -.62, [(.085, 2.27), (.095, 2.5), (.085, 2.74)], glass)
    lathe(x, -.62, [(.1, 2.74), (.16, 2.76), (.15, 2.8), (.06, 2.94), (.03, 3.02), (0, 3.06)], gold)
    for k in range(6): a = pi/3*k; lathe(x+.125*cos(a), -.62+.125*sin(a), [(.008, 2.25), (.008, 2.76)], gold, 10)
    flat('bracket', [arc(x, 2.35, .16, 0, 2*pi, 48)[:-1]], .05, .47, gold, bevel=.02)
    p = bpy.data.lights.new('lantern', 'POINT'); p.energy = 70; p.color = (1, .66, .34); p.shadow_soft_size = .12; o = bpy.data.objects.new('lantern', p); o.location = (x, -.95, 2.5); col.objects.link(o)
    for a, b, c0, d in ((x-.75, .5, x+.75, 4.6),): bead('wall panel', [(a, b), (a, d), (c0, d), (c0, b)], .016, .43, gold)
bead('skirting', [(-14, .2), (-2.5, .2)], .02, .44, gold, None, False); bead('skirting', [(14, .2), (2.5, .2)], .02, .44, gold, None, False)
t = bpy.data.curves.new('name', 'FONT'); t.body = 'Global Gates'; t.font = bpy.data.fonts.load(fontfile); t.size = .5; t.align_x = 'CENTER'; t.extrude = .022; t.bevel_depth = .006; t.bevel_resolution = 3
o = put(bpy.data.objects.new('name', t), 'name', letters, None, -.46); o.location.z = 4.72
def plane(name, w, d, loc, m, upright=False):
    me = bpy.data.meshes.new(name); me.from_pydata([(-w/2, -d/2, 0), (w/2, -d/2, 0), (w/2, d/2, 0), (-w/2, d/2, 0)], [], [(0, 1, 2, 3)]); uv = me.uv_layers.new()
    for i, q in enumerate(((0, 0), (1, 0), (1, 1), (0, 1))): uv.data[i].uv = q
    o = bpy.data.objects.new(name, me); o.location = loc; me.materials.append(m); col.objects.link(o)
    if upright: o.rotation_euler.x = pi/2
    return o
plane('floor', 30, 26, (0, -12.9, 0), floor)

# ---------- the world outside
def outside(n, l, b):
    i = n.new('ShaderNodeTexImage'); i.image = bpy.data.images.load(photo); i.interpolation = 'Cubic'; e = node(n, 'ShaderNodeEmission', Strength=1.9)
    l.new(i.outputs[0], e.inputs[0]); l.new(e.outputs[0], n['Material Output'].inputs[0])
sky = plane('outside', 15.6, 11.7, (0, 9.6, 2.7), mat('outside', (1, 1, 1), build=outside), True); sky.visible_shadow = False
def light(kind, name, loc, aim, energy, color, size=1, size_y=None):
    d = bpy.data.lights.new(name, kind); d.energy = energy; d.color = color
    if kind == 'AREA': d.shape = 'RECTANGLE'; d.size = size; d.size_y = size_y or size
    if kind == 'SUN': d.angle = size
    o = bpy.data.objects.new(name, d); o.location = loc; o.rotation_euler = (Vector(aim)-Vector(loc)).to_track_quat('-Z', 'Y').to_euler(); o.visible_glossy = name not in ('name light', 'top'); col.objects.link(o); return o
light('SUN', 'sun', (1.3, 8, 5.2), (0, 0, .6), 6, (1, .84, .58), .03)
light('AREA', 'key', (-4.5, -7.5, 6.5), (0, 0, 2.0), 210, (1, .84, .62), 1.6, 3)
light('AREA', 'card', (0, -14.5, 4.6), (0, 0, 2.4), 420, (1, .86, .66), 9, 2.4)
light('AREA', 'card left', (-5.2, -5.5, 2.4), (-.4, 0, 2.2), 70, (1, .9, .74), .5, 4.4)
light('AREA', 'card right', (5.2, -5.5, 2.4), (.4, 0, 2.2), 70, (1, .9, .74), .5, 4.4)
light('AREA', 'name light', (0, -3.4, 6.6), (0, -.4, 4.8), 42, (1, .82, .52), 3, .4)
light('AREA', 'fill', (5.5, -8, 4.5), (0, 0, 2), 130, (.62, .76, 1), 1, 4)
light('AREA', 'top', (0, -2.6, 6.8), (0, -.4, 2.6), 70, (1, .8, .55), 4, .5)
w = bpy.data.worlds.new('room'); sc.world = w; w.use_nodes = True; w.node_tree.nodes['Background'].inputs[0].default_value = (.03, .045, .09, 1); w.node_tree.nodes['Background'].inputs[1].default_value = 1.1

# ---------- movement
cam = bpy.data.objects.new('cam', bpy.data.cameras.new('cam')); col.objects.link(cam); sc.camera = cam
tall = shape == 'tall'; cam.data.sensor_fit = 'VERTICAL' if tall else 'HORIZONTAL'; cam.data.sensor_width = 36; cam.data.sensor_height = 36; cam.data.lens = 34 if tall else 33
start, stop = (-8.3 if tall else -10.6), .5
smooth = lambda x: (lambda t: t*t*t*(t*(t*6-15)+10))(max(0, min(1, x)))
walked = lambda s: start+(stop-start)*(.05*s/3.5 + .95*(max(0, s-.95)/2.55)**2.6)
speed = (walked(WALK/FPS)-walked(WALK/FPS-.001))/.001; REST = (LAST-WALK)/FPS   # past the doors the walk eases to a stop
for f in range(0, LAST+2):
    s = f/FPS
    a = smooth((s-.55)/1.75)*math.radians(104)
    hinges[0].rotation_euler.z = a; hinges[1].rotation_euler.z = -a
    u = min(1, max(0, s-WALK/FPS)/REST); y = walked(min(s, WALK/FPS)) + speed*REST*(1-(1-u)**3)/3
    cam.location = (0, y, 1.75+.2*smooth((s-1)/2.2)); cam.rotation_euler = (pi/2+(.045 if tall else .036)*(1-smooth((s-1)/2)), 0, 0)
    for o, k in ((hinges[0], 'rotation_euler'), (hinges[1], 'rotation_euler'), (cam, 'location'), (cam, 'rotation_euler')): o.keyframe_insert(k, frame=f)

import os
r = sc.render; r.engine = os.environ.get('ENGINE', 'CYCLES'); r.fps = FPS; r.resolution_x = width; r.resolution_y = int(width*(16/9 if tall else 9/16)); r.resolution_percentage = 100
y = sc.cycles; y.samples = spp; y.use_adaptive_sampling = True; y.adaptive_threshold = .05; y.use_denoising = True; y.denoiser = 'OPENIMAGEDENOISE'
e = sc.eevee; e.taa_render_samples = spp; e.use_raytracing = True; e.use_shadows = True
y.max_bounces = 6; y.diffuse_bounces = 2; y.glossy_bounces = 4; y.transmission_bounces = 1; y.caustics_reflective = False; y.caustics_refractive = False; y.sample_clamp_indirect = 4
r.use_persistent_data = True; r.use_motion_blur = True; r.motion_blur_shutter = .45
sc.view_settings.view_transform = 'AgX'
try: sc.view_settings.look = 'AgX - Medium High Contrast'
except Exception as e: print('look', e)
r.image_settings.file_format = 'PNG'
import os, time
if os.environ.get('MATTE'):   # white where the doorway is open, black where the gate stands: the website shows through the white
    bpy.data.objects.remove(sky)
    for o in [o for o in bpy.data.objects if o.type == 'LIGHT']: bpy.data.objects.remove(o)
    dark = bpy.data.materials.new('dark'); dark.use_nodes = True; n = dark.node_tree.nodes; e = n.new('ShaderNodeEmission'); e.inputs[0].default_value = (0, 0, 0, 1)
    dark.node_tree.links.new(e.outputs[0], n['Material Output'].inputs[0]); sc.view_layers[0].material_override = dark
    b = w.node_tree.nodes['Background']; b.inputs[0].default_value = (1, 1, 1, 1); b.inputs[1].default_value = 1
    y.max_bounces = 0; y.use_denoising = False; y.use_adaptive_sampling = False; sc.view_settings.look = 'None'; sc.view_settings.view_transform = 'Raw'; r.image_settings.color_mode = 'BW'
for f in ([int(v) for v in frames.split(',')] if ',' in frames or frames.isdigit() else range(*[int(v) for v in frames.split(':')])):
    target = f'{out}{f:04d}.png'
    if os.path.exists(target) and ':' in frames: continue
    sc.frame_set(f); r.filepath = target; t0 = time.time(); bpy.ops.render.render(write_still=True); print('FRAME', f, round(time.time()-t0, 1), 's', flush=True)
